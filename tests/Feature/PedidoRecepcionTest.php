<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class PedidoRecepcionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'pedidos_testing',
            'database.connections.pedidos_testing' => ['driver' => 'sqlite', 'database' => ':memory:'],
            'cache.default' => 'array',
            'session.driver' => 'array',
        ]);
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('proveedor');
            $table->string('telefono_cliente');
            $table->string('nombre_cliente');
            $table->string('tienda', 50)->nullable();
            $table->json('referencias')->nullable();
            $table->integer('precio_final');
            $table->integer('paga_senial');
            $table->unsignedTinyInteger('confirmado')->nullable()->default(0);
            $table->timestamp('recibido_almacen_at')->nullable();
            $table->timestamp('recibido_tienda_at')->nullable();
            $table->string('usuario_registra');
            $table->timestamps();
        });
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email');
        });
        Schema::create('gestor_passwords', function (Blueprint $table) {
            $table->string('nombre_proveedor');
        });
        $this->withoutVite();
    }

    public function test_store_requires_an_allowed_shop_and_initializes_a_single_reference(): void
    {
        $this->actingAs($this->usuario());
        $url = route('app.pedido.store');
        foreach (['', 'OTRA'] as $tienda) {
            $this->post($url, $this->datos($tienda))->assertSessionHasErrors('tienda');
        }
        $this->assertDatabaseCount('pedidos', 0);
        $datos = $this->datos();
        $datos['referencias'][0] += ['cantidad_recibida' => 1, 'usuario_recepcion' => 'falso'];
        $this->post($url, $datos)->assertSessionHas('successToast');
        $pedido = Pedido::sole();
        $linea = $pedido->referencias[0];

        $this->assertSame('VILAFRANCA', $pedido->tienda);
        $this->assertSame(1234, $pedido->precio_final);
        $this->assertSame(0, $linea['cantidad_recibida']);
        $this->assertTrue(Str::isUuid($linea['linea_id']));
        $this->assertNull($linea['usuario_recepcion']);
        $this->assertSame([], $linea['historial_recepcion']);
    }

    public function test_receipts_persist_on_reload_and_gate_both_confirmation_transitions(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([1, 3]);
        [$primera, $segunda] = array_column($pedido->referencias, 'linea_id');
        $listado = route('app.pedidos.index');
        $confirmar = route('app.pedido.upadate.confirmacion', $pedido->id);

        $this->put($confirmar, ['estado' => 2])->assertSessionHasErrors('estado');
        $this->put($confirmar, ['estado' => 1])->assertSessionHasErrors('estado');
        $this->movimiento($pedido, $primera, 1)->assertSessionHas('successToast');
        $this->movimiento($pedido, $segunda, 1)->assertSessionHas('successToast');
        $this->put($confirmar, ['estado' => 1])->assertSessionHasErrors('estado');
        $this->get($listado)->assertInertia(fn (Assert $page) => $page
            ->where('pedidosData.0.confirmado', 0)
            ->where('pedidosData.0.referencias.0.cantidad_recibida', 1)
            ->where('pedidosData.0.referencias.1.cantidad_recibida', 1)
        );
        $this->movimiento($pedido, $segunda, 2, 1)->assertSessionHas('successToast');
        $this->assertTrue($pedido->fresh()->recepcionCompleta());
        $this->assertSame(0, $pedido->fresh()->confirmado);
        $this->put($confirmar, ['id' => 99999, 'estado' => 1])->assertSessionHas('successToast');
        $this->assertSame(1, $pedido->fresh()->confirmado);
        $this->assertNotNull($pedido->fresh()->recibido_almacen_at);
        $this->assertNull($pedido->fresh()->recibido_tienda_at);
        $this->movimiento($pedido, $segunda, 0, 2, 'corregir')->assertSessionHasErrors('cantidad');
        $this->put($confirmar, ['estado' => 0])->assertSessionHasErrors('estado');
        $this->put($confirmar, ['estado' => 2])->assertSessionHas('successToast');
        $this->assertSame(2, $pedido->fresh()->confirmado);
        $this->assertNotNull($pedido->fresh()->recibido_tienda_at);
    }

    public function test_both_roles_move_warehouse_orders_to_store_history_and_keep_real_confirmation_dates(): void
    {
        $this->travelTo(now()->startOfSecond());
        foreach (['app' => 'usuario', 'admin' => 'admin'] as $prefijo => $perfil) {
            $this->actingAs($this->usuario($perfil));
            $pedido = Pedido::create($this->datos() + [
                'usuario_registra' => 'pedidos@example.test',
                'created_at' => now()->subYear(),
            ]);
            $pedido->confirmado = 1;
            $pedido->save();

            $almacen = route("{$prefijo}.pedidos.confirmados.index.almacen");
            $historico = route("{$prefijo}.pedidos.confirmados.index");
            $vista = $prefijo === 'admin' ? 'Administrador/Pedidos/' : 'Pedidos/';
            $this->get($almacen)->assertInertia(fn (Assert $page) => $page
                ->component($vista . 'ConfirmadosAlmacen')
                ->where('pedidosData.0.id', $pedido->id)
                ->where('pedidosData.0.recibido_almacen_at', null)
                ->where('contadoresPedidos.almacen', 1)
            );

            $url = route("{$prefijo}.pedido.upadate.confirmacion", $pedido);
            $this->from($almacen)->put($url, ['estado' => 2])->assertRedirect($almacen);
            $pedido->refresh();
            $fechaRecepcion = $pedido->recibido_tienda_at;
            $this->assertSame(2, $pedido->confirmado);
            $this->assertNull($pedido->recibido_almacen_at);
            $this->assertTrue($fechaRecepcion->equalTo(now()));
            $this->travel(1)->minute();
            $this->put($url, ['estado' => 2])->assertSessionHas('successToast');
            $this->assertTrue($pedido->fresh()->recibido_tienda_at->equalTo($fechaRecepcion));
            $this->get($almacen)->assertInertia(fn (Assert $page) => $page
                ->has('pedidosData', 0)
                ->where('contadoresPedidos.almacen', 0)
            );
            $this->get($historico)->assertInertia(fn (Assert $page) => $page
                ->component($vista . 'Confirmados')
                ->where('pedidosData.0.id', $pedido->id)
                ->where('pedidosData.0.recibido_tienda_at', $fechaRecepcion->toISOString())
            );
        }
    }

    public function test_store_history_range_includes_the_end_date_and_only_state_two(): void
    {
        foreach ([['2026-10-01 08:00:00', 2], ['2026-10-02 23:59:59', 2], ['2026-10-02 23:59:59', 1], ['2026-10-03 00:00:00', 2]] as [$fecha, $estado]) {
            $pedido = Pedido::create($this->datos() + ['usuario_registra' => 'pedidos@example.test', 'created_at' => $fecha]);
            $pedido->confirmado = $estado;
            $pedido->save();
        }

        $rango = ['desde' => '2026-10-01', 'hasta' => '2026-10-02'];
        foreach (['app' => 'usuario', 'admin' => 'admin'] as $prefijo => $perfil) {
            $this->actingAs($this->usuario($perfil));
            $resultado = route("{$prefijo}.pedidos.confirmados.rangeSearch.result", $rango);
            $this->post(route("{$prefijo}.pedidos.confirmados.rangeSearch.post"), $rango)->assertRedirect($resultado);
            $this->get($resultado)->assertInertia(fn (Assert $page) => $page
                ->has('pedidosData', 2)
                ->where('contadoresPedidos.tienda', 2)
                ->where('pedidosData.0.id', 2)
                ->where('pedidosData.1.id', 1)
                ->where('pedidosData.0.recibido_tienda_at', null)
                ->where('rango', $rango)
            );
        }
    }

    public function test_navigation_counts_match_the_default_lists_for_both_roles(): void
    {
        $this->travelTo(now()->startOfSecond());
        foreach ([[0, 1, null], [null, 1, null], [0, 6, null], [1, 6, null],
            [2, 6, null], [2, 1, null], [2, 6, 1], [2, 6, 4]] as [$estado, $antiguedad, $recepcion]) {
            $pedido = Pedido::create($this->datos() + [
                'usuario_registra' => 'pedidos@example.test',
                'created_at' => now()->subMonths($antiguedad),
            ]);
            $pedido->confirmado = $estado;
            $pedido->recibido_tienda_at = $recepcion === null ? null : now()->subMonths($recepcion);
            $pedido->save();
        }

        $totales = ['pendientes' => 2, 'almacen' => 1, 'tienda' => 2];
        $rutas = [
            'pendientes' => 'pedidos.index',
            'almacen' => 'pedidos.confirmados.index.almacen',
            'tienda' => 'pedidos.confirmados.index',
        ];
        foreach (['app' => 'usuario', 'admin' => 'admin'] as $prefijo => $perfil) {
            $this->actingAs($this->usuario($perfil));
            foreach ($rutas as $estado => $ruta) {
                $this->get(route("{$prefijo}.{$ruta}"))->assertInertia(fn (Assert $page) => $page
                    ->where('contadoresPedidos', $totales)
                    ->has('pedidosData', $totales[$estado])
                );
            }
            $this->get(route("{$prefijo}.pedidos.rangeSearch"))->assertInertia(fn (Assert $page) => $page
                ->where('contadoresPedidos', $totales)
            );
        }
    }

    public function test_corrections_append_history_and_ignore_client_metadata(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([4]);
        $linea = $pedido->referencias[0]['linea_id'];
        $this->freezeTime();
        $this->movimiento($pedido, $linea, 3)->assertSessionHas('successToast');
        $this->travel(1)->minute();
        $this->post(route('app.pedido.recepcion', ['pedido' => $pedido, 'linea' => $linea]), [
            'accion' => 'corregir', 'cantidad' => 1, 'version' => 1,
            'proveedor' => 'Otro proveedor', 'tienda' => 'LOGISTICA', 'precio_final' => 1,
            'fecha_recepcion' => '2000-01-01', 'usuario_recepcion' => 'falso',
        ])->assertSessionHas('successToast');

        $pedido->refresh();
        $referencia = $pedido->referencias[0];
        $this->assertSame(1, $referencia['cantidad_recibida']);
        $this->assertSame(now()->toISOString(), $referencia['fecha_recepcion']);
        $this->assertSame('pedidos@example.test', $referencia['usuario_recepcion']);
        $this->assertSame(['recibir', 'corregir'], array_column($referencia['historial_recepcion'], 'accion'));
        $this->assertSame([0, 3], array_column($referencia['historial_recepcion'], 'cantidad_anterior'));
        $this->assertSame([3, 1], array_column($referencia['historial_recepcion'], 'cantidad_recibida'));
        $this->assertSame('Proveedor de prueba', $pedido->proveedor);
        $this->assertSame(4936, $pedido->precio_final);
        $this->assertSame('VILAFRANCA', $pedido->tienda);
    }

    public function test_competing_requests_cannot_apply_the_same_version_and_duplicate_codes_are_independent(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([4, 4]);
        [$primera, $segunda] = array_column($pedido->referencias, 'linea_id');
        $this->assertNotSame($primera, $segunda);

        // Both employees started from version zero. A different line can still be received.
        $this->movimiento($pedido, $primera, 2)->assertSessionHas('successToast');
        $this->actingAs($this->usuario('admin'));
        $this->movimiento($pedido, $primera, 2, prefijo: 'admin')->assertSessionHasErrors('cantidad');
        $this->movimiento($pedido, $segunda, 1, prefijo: 'admin')->assertSessionHas('successToast');
        $this->assertSame([2, 1], array_column($pedido->fresh()->referencias, 'cantidad_recibida'));
    }

    public function test_parallel_workers_do_not_double_receive_the_same_line(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([4]);
        $database = tempnam(sys_get_temp_dir(), 'pedidos-');
        $this->assertNotFalse($database);
        $workers = [];

        try {
            DB::statement('VACUUM INTO ?', [$database]);
            $workerCode = <<<'PHP'
                require 'vendor/autoload.php';
                $app = require 'bootstrap/app.php';
                $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
                [$script, $database, $pedido, $linea, $numero] = $argv;
                config([
                    'database.default' => 'pedidos_parallel',
                    'database.connections.pedidos_parallel' => ['driver' => 'sqlite', 'database' => $database],
                    'cache.default' => 'array',
                    'session.driver' => 'array',
                ]);
                $app['session.store']->start();
                $controller = $app->make(App\Http\Controllers\PedidoController::class);
                $request = Illuminate\Http\Request::create('/', 'POST', ['accion' => 'recibir', 'cantidad' => 2, 'version' => 0]);
                $request->setUserResolver(fn () => (new App\Models\User())->forceFill(['email' => "empleado{$numero}@example.test"]));
                touch("{$database}.{$numero}");
                $limite = microtime(true) + 5;
                while (! is_file("{$database}." . (3 - (int) $numero))) {
                    if (microtime(true) > $limite) throw new RuntimeException('Timeout waiting for the other worker.');
                    usleep(1000);
                    clearstatcache();
                }
                try {
                    $controller->registrarRecepcion($request, $pedido, $linea);
                    echo 'guardado';
                } catch (Illuminate\Validation\ValidationException $exception) {
                    if (! str_contains($exception->errors()['cantidad'][0] ?? '', 'Otro empleado')) throw $exception;
                    echo 'conflicto';
                }
                PHP;

            foreach ([1, 2] as $numero) {
                $workers[] = $worker = new Process(
                    [PHP_BINARY, '-r', $workerCode, $database, (string) $pedido->id, $pedido->referencias[0]['linea_id'], (string) $numero],
                    base_path(),
                    ['APP_ENV' => 'testing', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:'],
                    timeout: 15,
                );
                $worker->start();
            }

            $resultados = [];
            foreach ($workers as $worker) {
                $worker->wait();
                $this->assertTrue($worker->isSuccessful(), $worker->getOutput() . $worker->getErrorOutput());
                $resultados[] = $worker->getOutput();
            }
            $this->assertEqualsCanonicalizing(['guardado', 'conflicto'], $resultados);
            $pdo = new \PDO('sqlite:' . $database);
            $linea = json_decode($pdo->query('SELECT referencias FROM pedidos')->fetchColumn(), true)[0];
            unset($pdo);
            $this->assertSame(2, $linea['cantidad_recibida']);
            $this->assertCount(1, $linea['historial_recepcion']);
        } finally {
            foreach ($workers as $worker) {
                $worker->stop();
            }
            foreach (['', '.1', '.2', '-journal'] as $sufijo) {
                if (is_file($database . $sufijo)) unlink($database . $sufijo);
            }
        }
    }

    public function test_updates_keep_receipts_and_line_ids_and_reject_destructive_edits(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([3, 2]);
        [$primera, $segunda] = $pedido->referencias;
        $this->movimiento($pedido, $primera['linea_id'], 2)->assertSessionHas('successToast');
        $url = route('app.pedido.update', $pedido->id);
        $datos = $this->datos();
        $datos['referencias'] = [array_replace($primera, ['cantidad' => 1]), $segunda];
        $this->post($url, $datos)->assertSessionHasErrors('referencias.0.cantidad');
        $datos['referencias'] = [$segunda];
        $this->post($url, $datos)->assertSessionHasErrors('referencias');
        $datos['referencias'] = [$segunda, $primera, $this->linea(2)];
        $datos['tienda'] = 'TARRAGONA';
        $this->post($url, $datos)->assertSessionHas('successToast');
        $pedido->refresh();
        $this->assertSame([$segunda['linea_id'], $primera['linea_id']], array_slice(array_column($pedido->referencias, 'linea_id'), 0, 2));
        $this->assertSame([0, 2, 0], array_column($pedido->referencias, 'cantidad_recibida'));
        $this->assertCount(1, $pedido->referencias[1]['historial_recepcion']);
        $this->assertSame('TARRAGONA', $pedido->tienda);
    }

    public function test_editing_the_requested_quantity_invalidates_an_open_receipt_form(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([3]);
        $linea = $pedido->referencias[0];
        $datos = $this->datos();
        $datos['referencias'] = [array_replace($linea, ['cantidad' => 4])];
        $this->post(route('app.pedido.update', $pedido), $datos)->assertSessionHas('successToast');

        $this->movimiento($pedido, $linea['linea_id'], 3)->assertSessionHasErrors('cantidad');
        $this->movimiento($pedido, $linea['linea_id'], 4, 1)->assertSessionHas('successToast');
        $this->assertTrue($pedido->fresh()->recepcionCompleta());
    }

    public function test_confirmed_legacy_order_without_references_can_be_assigned_a_shop(): void
    {
        $this->actingAs($this->usuario());
        $datos = $this->datos(null);
        $datos['referencias'] = null;
        $pedido = Pedido::create($datos + ['usuario_registra' => 'pedidos@example.test']);
        $pedido->confirmado = 2;
        $pedido->save();
        $datos['referencias'] = [];
        $datos['tienda'] = 'IGUALADA';
        $datos['precio_final'] = 0;
        unset($datos['paga_senial']);

        $this->post(route('app.pedido.update', $pedido), $datos)->assertSessionHas('successToast');
        $this->assertSame('IGUALADA', $pedido->fresh()->tienda);
        $this->assertSame(2, $pedido->fresh()->confirmado);
        $this->assertNull($pedido->fresh()->referencias);
        $this->assertSame(1234, $pedido->fresh()->precio_final);
        $this->assertSame(500, $pedido->fresh()->paga_senial);

        $datos['paga_senial'] = 250;
        $this->post(route('app.pedido.update', $pedido), $datos)->assertSessionHas('successToast');
        $this->assertSame(1234, $pedido->fresh()->precio_final);
        $this->assertSame(250, $pedido->fresh()->paga_senial);
    }

    public function test_order_totals_use_whole_cents_and_preserve_existing_amounts_on_non_economic_edits(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([2, 3]);
        $this->assertSame(6170, $pedido->precio_final);
        $pedido->update(['precio_final' => 6000, 'paga_senial' => 400]);
        $url = route('app.pedido.update', $pedido);
        $datos = array_replace($this->datos('IGUALADA'), ['referencias' => array_reverse($pedido->referencias)]);
        unset($datos['paga_senial']);
        $this->post($url, $datos)->assertSessionHas('successToast');
        $this->assertSame(6000, $pedido->fresh()->precio_final);
        $this->assertSame(400, $pedido->fresh()->paga_senial);

        $datos['referencias'][0]['precio'] = 1234.5;
        $this->post($url, $datos)->assertSessionHasErrors('referencias.0.precio');
        $datos['referencias'][0]['precio'] = 2147483647;
        $this->post($url, $datos)->assertSessionHasErrors('precio_final');
        $datos['referencias'][0]['precio'] = 1000;
        $datos['paga_senial'] = 600.5;
        $this->post($url, $datos)->assertSessionHasErrors('paga_senial');
        $datos['paga_senial'] = 600;
        $this->post($url, $datos)->assertSessionHas('successToast');
        $this->assertSame(5468, $pedido->fresh()->precio_final);
        $this->assertSame(600, $pedido->fresh()->paga_senial);
    }

    public function test_only_admins_reopen_one_stage_at_a_time_and_keep_receipts(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([2]);
        $reabrir = route('admin.pedido.reabrir', $pedido);
        $confirmar = route('app.pedido.upadate.confirmacion', $pedido);
        $this->movimiento($pedido, $pedido->referencias[0]['linea_id'], 2)->assertSessionHas('successToast');
        $this->put($confirmar, ['estado' => 1])->assertSessionHas('successToast');
        $this->put($confirmar, ['estado' => 2])->assertSessionHas('successToast');
        $this->put($reabrir, ['estado_actual' => 2])->assertRedirect('/dashboard');
        $pedido->refresh();
        $lineas = $pedido->referencias;
        $fechaAlmacen = $pedido->recibido_almacen_at;
        $this->assertNotNull($fechaAlmacen);
        $this->assertNotNull($pedido->recibido_tienda_at);
        $this->assertSame(2, $pedido->confirmado);

        $this->actingAs($this->usuario('admin'));
        $this->put($reabrir, ['estado_actual' => 1])->assertSessionHasErrors('estado_actual');
        $this->put($reabrir, ['estado_actual' => 2])->assertSessionHas('successToast');
        $pedido->refresh();
        $this->assertSame(1, $pedido->confirmado);
        $this->assertEquals($fechaAlmacen, $pedido->recibido_almacen_at);
        $this->assertNull($pedido->recibido_tienda_at);
        $this->put($reabrir, ['estado_actual' => 2])->assertSessionHasErrors('estado_actual');
        $this->put($reabrir, ['estado_actual' => 1])->assertSessionHas('successToast');
        $pedido->refresh();
        $this->assertSame(0, $pedido->confirmado);
        $this->assertNull($pedido->recibido_almacen_at);
        $this->assertNull($pedido->recibido_tienda_at);
        $this->assertSame($lineas, $pedido->referencias);
        $this->assertFalse($pedido->puede_eliminar);
        $this->put($reabrir, ['estado_actual' => 0])->assertSessionHasErrors('estado_actual');
    }

    public function test_only_pending_orders_without_receipts_or_confirmations_can_be_deleted(): void
    {
        $this->actingAs($this->usuario());
        $pedido = $this->crearPedido([2]);
        $linea = $pedido->referencias[0]['linea_id'];
        $this->movimiento($pedido, $linea, 1)->assertSessionHas('successToast');
        $this->post(route('app.pedido.delete', $pedido))->assertSessionHasErrors('eliminar');
        $this->movimiento($pedido, $linea, 0, 1, 'corregir')->assertSessionHas('successToast');
        $this->post(route('app.pedido.delete', $pedido))->assertSessionHasErrors('eliminar');
        $this->assertModelExists($pedido);

        $historico = Pedido::create(array_replace($this->datos(), [
            'referencias' => null, 'usuario_registra' => 'pedidos@example.test',
        ]));
        $historico->forceFill(['confirmado' => 1])->save();
        $this->post(route('app.pedido.delete', $historico))->assertSessionHasErrors('eliminar');
        $this->actingAs($this->usuario('admin'));
        $this->put(route('admin.pedido.reabrir', $historico), ['estado_actual' => 1])->assertSessionHas('successToast');
        $this->assertNull($historico->fresh()->referencias);
        $this->post(route('admin.pedido.update', $historico), array_replace($this->datos('IGUALADA'), [
            'referencias' => [],
        ]))->assertSessionHas('successToast');
        $this->post(route('admin.pedido.delete', $historico))->assertSessionHasErrors('eliminar');
        $this->assertModelExists($historico);

        $pendiente = Pedido::create($this->datos() + ['usuario_registra' => 'pedidos@example.test']);
        $this->actingAs($this->usuario());
        $this->post(route('app.pedido.delete', $pendiente))->assertSessionHas('successToast');
        $this->assertModelMissing($pendiente);
    }

    public function test_legacy_rows_remain_untouched_on_read_and_can_receive_or_keep_their_confirmation(): void
    {
        $this->actingAs($this->usuario());
        $datos = $this->datos(null) + ['usuario_registra' => 'pedidos@example.test'];
        $datos['referencias'][0]['detalle_previo'] = 'Se conserva';
        $pendiente = Pedido::create($datos);
        $confirmado = Pedido::create($datos);
        $confirmado->confirmado = 1;
        $confirmado->save();
        $linea = $pendiente->referencias[0]['linea_id'];
        $this->get(route('app.pedidos.index'))->assertInertia(fn (Assert $page) => $page
            ->where('pedidosData.0.tienda', null)
            ->where('pedidosData.0.referencias.0.linea_id', $linea)
            ->missing('pedidosData.0.referencias.0.cantidad_recibida')
        );
        $this->assertArrayNotHasKey('linea_id', json_decode(DB::table('pedidos')->where('id', $pendiente->id)->value('referencias'), true)[0]);
        $this->movimiento($pendiente, $linea, 1)->assertSessionHas('successToast');
        $this->assertSame($linea, $pendiente->fresh()->referencias[0]['linea_id']);
        $this->assertSame('Se conserva', $pendiente->fresh()->referencias[0]['detalle_previo']);
        $datos['referencias'] = $pendiente->fresh()->referencias;
        $datos['tienda'] = 'VENDRELL';
        $this->post(route('app.pedido.update', $pendiente), $datos)->assertSessionHas('successToast');
        $this->assertSame('VENDRELL', $pendiente->fresh()->tienda);

        $this->movimiento($confirmado, $confirmado->referencias[0]['linea_id'], 1)->assertSessionHasErrors('cantidad');
        $this->put(route('app.pedido.upadate.confirmacion', $confirmado), ['estado' => 2])->assertSessionHas('successToast');
        $this->assertSame(2, $confirmado->fresh()->confirmado);
        $this->assertArrayNotHasKey('cantidad_recibida', $confirmado->fresh()->referencias[0]);
    }

    public function test_receipt_requires_authorization_valid_quantities_and_a_line_in_the_route_order(): void
    {
        $pedido = Pedido::create($this->datos() + ['usuario_registra' => 'pedidos@example.test']);
        $linea = $pedido->referencias[0]['linea_id'];
        $this->movimiento($pedido, $linea, 1)->assertRedirect(route('login'));
        $this->actingAs($this->usuario());
        $this->movimiento($pedido, $linea, 1, prefijo: 'admin')->assertRedirect('/dashboard');
        $this->movimiento($pedido, Str::uuid()->toString(), 1)->assertNotFound();
        foreach ([-1, 0, 0.5, 2] as $invalida) {
            $this->movimiento($pedido, $linea, $invalida)->assertSessionHasErrors('cantidad');
        }
        $this->actingAs($this->usuario('admin'));
        $this->movimiento($pedido, $linea, 1, prefijo: 'admin')->assertSessionHas('successToast');
        $this->get(route('admin.pedidos.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Administrador/Pedidos/Index')
            ->where('pedidosData.0.referencias.0.cantidad_recibida', 1)
            ->where('pedidosData.0.referencias.0.usuario_recepcion', 'admin@example.test')
        );
    }

    private function crearPedido(array $cantidades): Pedido
    {
        $datos = $this->datos();
        $datos['referencias'] = array_map($this->linea(...), $cantidades);
        $this->post(route('app.pedido.store'), $datos)->assertSessionHas('successToast');

        return Pedido::sole();
    }

    private function movimiento(Pedido $pedido, string $linea, int|float $cantidad, int $version = 0, string $accion = 'recibir', string $prefijo = 'app')
    {
        return $this->post(route("{$prefijo}.pedido.recepcion", ['pedido' => $pedido, 'linea' => $linea]), compact('accion', 'cantidad', 'version'));
    }

    private function datos(?string $tienda = 'VILAFRANCA'): array
    {
        return [
            'proveedor' => 'Proveedor de prueba',
            'tienda' => $tienda,
            'telefono_cliente' => '600000000',
            'nombre_cliente' => 'Cliente de prueba',
            'referencias' => [$this->linea(1)],
            'precio_final' => 1234,
            'paga_senial' => 500,
        ];
    }

    private function linea(int $cantidad): array
    {
        return ['nombre' => 'REF-1', 'descripcion' => 'Una pieza', 'cantidad' => $cantidad, 'precio' => 1234];
    }

    private function usuario(string $perfil = 'usuario'): User
    {
        return (new User())->forceFill([
            'id' => $perfil === 'admin' ? 2 : 1,
            'email' => $perfil === 'admin' ? 'admin@example.test' : 'pedidos@example.test',
            'tipo_perfil' => $perfil,
        ]);
    }
}
