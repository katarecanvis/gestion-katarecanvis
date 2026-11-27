<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\GestorPasswords;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;


class AbonoController extends BaseController
{
    private const TIENDAS = ['VILAFRANCA', 'VENDRELL', 'TARRAGONA', 'IGUALADA', 'LOGISTICA'];

    public function index()
    {
        $proveedores = Cache::remember(
            'proveedores:nombres', 600,
            fn () => GestorPasswords::orderBy('nombre_proveedor')->pluck('nombre_proveedor')->all()
        );

        $abonosData = Abono::orderByDesc('id')->with('user')->get()->map(function (Abono $abono) {
            $data = $abono->toArray();
            $data['tiene_albaran'] = (bool) $abono->foto_albaran;
            $data['albaran_es_imagen'] = $data['tiene_albaran']
                && pathinfo($abono->foto_albaran, PATHINFO_EXTENSION) !== 'pdf';

            return $data;
        });

        return $this->inertia('Abonos/Index', [
            'abonosData' => $abonosData,
            'proveedores' => $proveedores,
            'tiendas' => self::TIENDAS,
        ], true);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedAbono($request, ['required']);
        $validated['usuario_registra'] = Auth::user()->email;
        $path = $this->storeAlbaran($request);

        try {
            $validated['foto_albaran'] = $path;
            Abono::create($validated);
        } catch (Throwable $e) {
            $this->deleteAlbaran($path);
            throw $e;
        }

        return redirect()->back()->with('successToast', 'Abono creado correctamente.');
    }

    public function albaran(Request $request, Abono $abono)
    {
        $disk = Storage::disk('local');
        $path = $abono->foto_albaran;
        abort_unless($path && $disk->exists($path), 404);

        $filename = 'albaran-' . $abono->id . '.' . pathinfo($path, PATHINFO_EXTENSION);
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];

        return $request->boolean('descargar')
            ? $disk->download($path, $filename, $headers)
            : $disk->response($path, $filename, $headers);
    }

    public function update(Request $request, $id)
    {
        $this->saveAbono($request, $id);

        return redirect()->back()->with('successToast', 'Abono modificado correctamente.');
    }

    public function updateAlbaran(Request $request, Abono $abono)
    {
        $request->validate(['foto_albaran' => $this->albaranRules('required')]);
        $this->saveAbono($request, $abono->getKey(), onlyAlbaran: true);

        return redirect()->back()->with('successToast', 'Albarán guardado correctamente.');
    }

    private function saveAbono(Request $request, $id, bool $onlyAlbaran = false): void
    {
        $path = null;

        try {
            $oldPath = DB::transaction(function () use ($request, $id, $onlyAlbaran, &$path) {
                $abono = Abono::lockForUpdate()->findOrFail($id);
                $validated = $onlyAlbaran ? [] : $this->validatedAbono(
                    $request,
                    ['sometimes', $abono->tienda === null ? 'nullable' : 'required']
                );
                $path = $this->storeAlbaran($request);
                $oldPath = null;

                if ($path !== null) {
                    $oldPath = $abono->foto_albaran;
                    $validated['foto_albaran'] = $path;
                } else {
                    unset($validated['foto_albaran']);
                }

                if ($onlyAlbaran) {
                    Abono::withoutTimestamps(fn () => $abono->update($validated));
                } else {
                    $abono->update($validated);
                }

                return $oldPath;
            });
        } catch (Throwable $e) {
            $this->deleteAlbaran($path);
            throw $e;
        }

        $this->deleteAlbaran($oldPath);
    }

    private function validatedAbono(Request $request, array $tiendaRules): array
    {
        return $request->validate([
            'referencia' => 'required|string|max:255',
            'proveedor' => 'required|string',
            'cantidad' => 'required|numeric',
            'estado' => 'required|numeric',
            'valor_casco' => 'required|numeric|min:0',
            'tienda' => [...$tiendaRules, 'string', Rule::in(self::TIENDAS)],
            'foto_albaran' => $this->albaranRules('nullable'),
        ]);
    }

    private function albaranRules(string $presence): array
    {
        return [
            $presence, 'file', 'max:10240',
            'mimetypes:image/jpeg,image/png,image/webp,application/pdf',
            'extensions:jpg,jpeg,png,webp,pdf',
        ];
    }

    private function storeAlbaran(Request $request): ?string
    {
        $file = $request->file('foto_albaran');

        if ($file === null) {
            return null;
        }

        $directory = 'abonos/albaranes';
        $filename = $file->hashName();

        try {
            $path = $file->storeAs($directory, $filename, 'local');

            if ($path === false) {
                throw new RuntimeException('No se pudo guardar el albarán.');
            }

            return $path;
        } catch (Throwable $e) {
            $this->deleteAlbaran($directory . '/' . $filename);
            throw $e;
        }
    }

    private function deleteAlbaran(?string $path): void
    {
        if ($path === null) {
            return;
        }

        try {
            if (! Storage::disk('local')->delete($path)) {
                throw new RuntimeException('No se pudo eliminar el albarán: ' . $path);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

     /**
     * Update estado in the specified resource in storage.
     */
    public function updateEstado(Request $request,$id)
    {
        try {
            
            $validated = $request->validate([
                'estado' => 'required|numeric',
            ]);

            $abono = Abono::findOrFail($id);
            $abono->update($validated);

            return redirect()->back()->with('successToast', 'Estado modificado correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e;
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw $e;
            // return redirect()->back()->with('error', 'Error inesperado: ' . $e->getMessage());
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $path = DB::transaction(function () use ($id) {
            $abono = Abono::lockForUpdate()->findOrFail($id);
            $abono->delete();

            return $abono->foto_albaran;
        });

        $this->deleteAlbaran($path);

        return redirect()->back()->with('successToast', 'Abono eliminado correctamente.');
    }
}
