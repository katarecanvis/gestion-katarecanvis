<?php

namespace Tests\Feature;

use App\Models\Abono;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AbonoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'abonos_testing',
            'database.connections.abonos_testing' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
            ],
            'cache.default' => 'array',
            'session.driver' => 'array',
        ]);

        // Define the expected schema locally without executing the new migration.
        Schema::create('abonos', function (Blueprint $table) {
            $table->id();
            $table->string('referencia');
            $table->string('proveedor');
            $table->integer('cantidad');
            $table->integer('estado');
            $table->integer('valor_casco')->nullable();
            $table->string('usuario_registra');
            $table->string('tienda', 50)->nullable();
            $table->string('foto_albaran')->nullable();
            $table->timestamps();
        });
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email');
        });
        Schema::create('gestor_passwords', function (Blueprint $table) {
            $table->string('nombre_proveedor');
        });

        Storage::fake('local');
        $this->withoutVite();
    }

    public function test_new_abonos_require_a_permitted_store_but_the_attachment_is_optional(): void
    {
        $this->actingAs($this->user());

        $this->post(route('app.abono.store'), $this->payload(['tienda' => '']))
            ->assertSessionHasErrors('tienda');
        $this->post(route('app.abono.store'), $this->payload(['tienda' => 'OTRA']))
            ->assertSessionHasErrors('tienda');
        $this->assertDatabaseCount('abonos', 0);

        $this->post(route('app.abono.store'), $this->payload())
            ->assertSessionHas('successToast');

        $abono = Abono::sole();
        $this->assertSame('VILAFRANCA', $abono->tienda);
        $this->assertSame(1234, $abono->valor_casco);
        $this->assertNull($abono->foto_albaran);
        $this->assertNotNull($abono->created_at);
    }

    public function test_legacy_abonos_can_keep_their_store_unassigned_until_it_is_selected(): void
    {
        $this->actingAs($this->user());
        $abono = Abono::create($this->payload(['tienda' => null, 'usuario_registra' => 'abonos@example.test']));
        $createdAt = $abono->created_at;
        $this->travel(1)->day();

        $url = route('app.abono.update', $abono->id);
        $this->post($url, $this->payload(['tienda' => '', 'referencia' => 'EDITADO']))
            ->assertSessionHas('successToast');
        $this->assertNull($abono->fresh()->tienda);
        $this->post($url, $this->payload(['tienda' => 'LOGISTICA', 'created_at' => now()->toISOString()]))
            ->assertSessionHas('successToast');
        $this->post($url, $this->payload(['tienda' => '']))
            ->assertSessionHasErrors('tienda');
        $this->post($url, $this->payload(['tienda' => 'OTRA']))
            ->assertSessionHasErrors('tienda');

        $this->assertSame('LOGISTICA', $abono->fresh()->tienda);
        $this->assertTrue($createdAt->equalTo($abono->fresh()->created_at));
    }

    public function test_attachment_validation_rejects_wrong_content_extension_and_size(): void
    {
        $this->actingAs($this->user());
        $files = [
            UploadedFile::fake()->create('albaran.pdf', 10241, 'application/pdf'),
            UploadedFile::fake()->create('albaran.pdf', 1, 'text/plain'),
            UploadedFile::fake()->create('albaran.txt', 1, 'application/pdf'),
        ];

        foreach ($files as $file) {
            $this->post(route('app.abono.store'), $this->payload(['foto_albaran' => $file]))
                ->assertSessionHasErrors('foto_albaran');
        }

        $this->assertDatabaseCount('abonos', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_attachment_access_uses_existing_permissions_and_keeps_storage_paths_private(): void
    {
        $this->actingAs($this->user('admin'));
        $this->post(route('admin.abono.store'), $this->payload(['foto_albaran' => $this->pdf()]))
            ->assertSessionHas('successToast');
        $abono = Abono::sole();
        $this->assertMatchesRegularExpression('~^abonos/albaranes/[a-zA-Z0-9]+\.pdf$~', $abono->foto_albaran);

        $adminUrl = route('admin.abono.albaran', $abono);
        $appUrl = route('app.abono.albaran', $abono);
        $this->get($adminUrl)->assertOk()->assertHeader('Content-Disposition', "inline; filename=albaran-{$abono->id}.pdf");
        $this->get(route('admin.abonos.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Administrador/Abonos/Index')
            ->where('abonosData.0.tiene_albaran', true)
            ->where('abonosData.0.albaran_es_imagen', false)
            ->missing('abonosData.0.foto_albaran')
        );

        $this->actingAs($this->user());
        $this->get($adminUrl)->assertRedirect('/dashboard');
        $this->get($appUrl . '?descargar=1')->assertDownload("albaran-{$abono->id}.pdf");
        $this->get(route('app.abonos.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Abonos/Index')
            ->where('abonosData.0.tienda', 'VILAFRANCA')
            ->has('abonosData.0.created_at')
            ->missing('abonosData.0.foto_albaran')
        );

        auth()->forgetGuards();
        $this->flushSession();
        $this->get($appUrl)->assertRedirect(route('login'));
        $this->get($adminUrl)->assertRedirect(route('login'));
    }

    public function test_update_preserves_or_replaces_the_file_and_deletion_removes_it(): void
    {
        $this->actingAs($this->user());
        $this->post(route('app.abono.store'), $this->payload(['foto_albaran' => $this->pdf()]));
        $abono = Abono::sole();
        $oldPath = $abono->foto_albaran;
        $url = route('app.abono.update', $abono->id);

        $this->post($url, $this->payload(['foto_albaran' => '']))->assertSessionHas('successToast');
        $this->assertSame($oldPath, $abono->fresh()->foto_albaran);
        Storage::disk('local')->assertExists($oldPath);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aGf8AAAAASUVORK5CYII=');
        $this->post($url, $this->payload(['foto_albaran' => UploadedFile::fake()->createWithContent('foto.png', $png)]))
            ->assertSessionHas('successToast');
        $newPath = $abono->fresh()->foto_albaran;
        Storage::disk('local')->assertMissing($oldPath)->assertExists($newPath);
        $this->get(route('app.abono.albaran', $abono))->assertHeader('Content-Type', 'image/png');

        $this->post(route('app.abono.destroy', $abono->id))->assertSessionHas('successToast');
        Storage::disk('local')->assertMissing($newPath);
        $this->get(route('app.abono.albaran', $abono))->assertNotFound();
    }

    public function test_database_failures_preserve_existing_files_and_remove_failed_uploads(): void
    {
        $this->actingAs($this->user());
        $this->post(route('app.abono.store'), $this->payload(['foto_albaran' => $this->pdf()]));
        $abono = Abono::sole();

        foreach (['insert', 'update', 'delete'] as $operation) {
            DB::unprepared("CREATE TRIGGER reject_{$operation} BEFORE {$operation} ON abonos
                BEGIN SELECT RAISE(ABORT, 'test failure'); END");
        }

        $this->post(route('app.abono.store'), $this->payload(['foto_albaran' => $this->pdf()]))->assertServerError();
        $this->post(route('app.abono.update', $abono->id), $this->payload(['foto_albaran' => $this->pdf()]))
            ->assertServerError();
        $this->post(route('app.abono.albaran.update', $abono), ['foto_albaran' => $this->pdf()])
            ->assertServerError();
        $this->post(route('app.abono.destroy', $abono->id))->assertServerError();

        $this->assertSame($abono->foto_albaran, Abono::sole()->foto_albaran);
        $this->assertSame([$abono->foto_albaran], Storage::disk('local')->allFiles());
    }

    public function test_list_upload_and_replacement_change_only_the_attachment_on_a_legacy_abono(): void
    {
        $this->actingAs($this->user());
        $abono = Abono::create($this->payload(['tienda' => null, 'usuario_registra' => 'abonos@example.test']));
        $original = $abono->refresh()->getAttributes();
        unset($original['foto_albaran']);
        $this->travel(1)->day();
        $list = route('app.abonos.index');
        $this->get($list)->assertInertia(fn (Assert $page) => $page
            ->where('abonosData.0.tiene_albaran', false)
        );

        $this->from($list)->post(route('app.abono.albaran.update', $abono), ['foto_albaran' => $this->pdf()])
            ->assertRedirect($list)
            ->assertSessionHas('successToast');
        $abono->refresh();
        $oldPath = $abono->foto_albaran;
        Storage::disk('local')->assertExists($oldPath);
        $this->get($list)->assertInertia(fn (Assert $page) => $page
            ->where('abonosData.0.tiene_albaran', true)
            ->where('abonosData.0.albaran_es_imagen', false)
        );
        $this->get(route('app.abono.albaran', $abono))->assertOk()->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($this->user('admin'));
        $adminList = route('admin.abonos.index');
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aGf8AAAAASUVORK5CYII=');
        $this->from($adminList)->post(route('admin.abono.albaran.update', $abono), [
            'foto_albaran' => UploadedFile::fake()->createWithContent('foto.png', $png),
            'tienda' => 'IGUALADA',
            'estado' => 1,
            'referencia' => 'CAMBIO NO APLICABLE',
            'created_at' => now()->toISOString(),
        ])->assertRedirect($adminList)->assertSessionHas('successToast');

        $abono->refresh();
        $updated = $abono->getAttributes();
        unset($updated['foto_albaran']);
        $this->assertSame($original, $updated);
        Storage::disk('local')->assertMissing($oldPath)->assertExists($abono->foto_albaran);
        $this->get($adminList)->assertInertia(fn (Assert $page) => $page
            ->where('abonosData.0.tiene_albaran', true)
            ->where('abonosData.0.albaran_es_imagen', true)
        );
        $this->get(route('admin.abono.albaran', $abono))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get(route('admin.abono.albaran', ['abono' => $abono, 'descargar' => 1]))
            ->assertDownload("albaran-{$abono->id}.png");
    }

    public function test_list_upload_requires_an_allowed_file_and_existing_permissions(): void
    {
        $abono = Abono::create($this->payload(['tienda' => null, 'usuario_registra' => 'abonos@example.test']));
        $url = route('app.abono.albaran.update', $abono);
        $adminUrl = route('admin.abono.albaran.update', $abono);

        $this->post($url, ['foto_albaran' => $this->pdf()])->assertRedirect(route('login'));
        $this->post($adminUrl, ['foto_albaran' => $this->pdf()])->assertRedirect(route('login'));

        $this->actingAs($this->user());
        $this->post($adminUrl, ['foto_albaran' => $this->pdf()])->assertRedirect('/dashboard');
        $this->post($url)->assertSessionHasErrors('foto_albaran');
        foreach ([
            UploadedFile::fake()->create('albaran.pdf', 10241, 'application/pdf'),
            UploadedFile::fake()->create('albaran.pdf', 1, 'text/plain'),
            UploadedFile::fake()->create('albaran.txt', 1, 'application/pdf'),
        ] as $file) {
            $this->post($url, ['foto_albaran' => $file])->assertSessionHasErrors('foto_albaran');
        }

        $this->assertNull($abono->fresh()->foto_albaran);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    private function user(string $profile = 'usuario'): User
    {
        return (new User())->forceFill([
            'id' => 1,
            'email' => 'abonos@example.test',
            'tipo_perfil' => $profile,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'referencia' => 'AB-123',
            'proveedor' => 'Proveedor de prueba',
            'cantidad' => 1,
            'estado' => 0,
            'valor_casco' => 1234,
            'tienda' => 'VILAFRANCA',
        ], $overrides);
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('albaran.pdf', "%PDF-1.4\n%%EOF\n");
    }
}
