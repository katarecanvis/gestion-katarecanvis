<?php

namespace App\Http\Controllers;

use App\Models\Garantia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
//proveedores
use Illuminate\Support\Facades\Cache;
use App\Models\GestorPasswords;
class GarantiaController extends BaseController
{
    protected $proveedoresArray = [];
    public function __construct()
    {
        $this->proveedoresArray = Cache::remember(
            'proveedores:nombres', 600,
            fn () => GestorPasswords::orderBy('nombre_proveedor')
                    ->pluck('nombre_proveedor')
                    ->all() // mejor que toArray() para pluck
        );
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $pdfDirectory = public_path('pdfs/garantias-templates');
        $pdfFiles = [];

        if (is_dir($pdfDirectory)) {
            $files = scandir($pdfDirectory);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'pdf') {
                    $pdfFiles[] = $file;
                }
            }
        }

        // return Inertia::render('Garantias/Index', ['garantiaData' => Garantia::orderBy('id', 'desc')->get(),'proveedores' => $proveedoresArray]);
        return $this->inertia('Garantias/Index', ['garantiaData' => Garantia::orderBy('id', 'desc')->with('user')->get(),'proveedores' => $this->proveedoresArray,'pdfFiles' => $pdfFiles],true);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {

            $validated = $request->validate([
                'proveedor' =>  'required|string|max:255',
                'telefono_cliente' => 'required|string|max:30',
                'nombre_cliente' => 'required|string|max:255',
                'referencia' => 'required|string|max:255',
                'tienda' => 'required|string|in:VILAFRANCA,VENDRELL,TARRAGONA,IGUALADA,VILA-LOGISTICA',
                'documento_pdf' => 'nullable|file|mimes:pdf,jpeg,png,jpg',
                'imagen_ficha' => 'nullable|image|mimes:jpeg,png,jpg',
                'estado_garantia' => 'required|string|in:pendiente,completada,rechazada',
            ]);

            // PDF
            if ($request->hasFile('documento_pdf')) {
                $pdf = $request->file('documento_pdf');
                $pdfName = (string) Str::uuid().'.'.strtolower($pdf->getClientOriginalExtension());
                // crea la carpeta y guarda (Storage lo hace solo, no uses mkdir)
                Storage::disk('local')->putFileAs("pdfs/garantias", $pdf, $pdfName);
                // guarda SOLO el nombre (como ya haces)
                $validated['documento_pdf'] = $pdfName;
            }

            // Imagen
            if ($request->hasFile('imagen_ficha')) {
                $img = $request->file('imagen_ficha');
                $imgName = (string) Str::uuid().'.'.strtolower($img->getClientOriginalExtension());
                Storage::disk('local')->putFileAs("images/fichas_tecnicas", $img, $imgName);
                $validated['imagen_ficha'] = $imgName;
            }

            $validated['usuario_registra'] = Auth::user()->email;
            Garantia::create($validated);
            return redirect()->back()->with('successToast', 'Garantia creada correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            // return redirect()->back()->with('errorToast', 'Error inesperado: ' . $e->getMessage());
            throw $e; 

        }
    }

   
    public function show(string $tipo, string $filename)
    {
        $filename = basename($filename);
        // Mapea el "tipo" a la carpeta real donde guardaste
        $base = match ($tipo) {
            'pdfs'   => 'pdfs/garantias',
            'images' => 'images/fichas_tecnicas',
            default  => null,
        };

        abort_if(!$base, 404);
        $path = "{$base}/{$filename}"; // <-- ahora sí coincide con tu árbol
        abort_unless(Storage::disk('local')->exists($path), 404);
        $absolute = storage_path("app/{$path}");

        return response()->file($absolute, [
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
            'Cache-Control'       => 'public, max-age=86400',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
         //
         try {

            $validated = $request->validate([
                'proveedor' =>  'required|string|max:255',
                'telefono_cliente' => 'required|string|max:30',
                'nombre_cliente' => 'required|string|max:255',
                'referencia' => 'required|string|max:255',
                'tienda' => 'required|string|in:VILAFRANCA,VENDRELL,TARRAGONA,IGUALADA,VILA-LOGISTICA',
                'estado_garantia' => 'required|string|in:pendiente,completada,rechazada',
            ]);

            Garantia::where('id',$id)->update($validated);
            return redirect()->back()->with('successToast', 'Garantia actualizada correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            // return redirect()->back()->with('errorToast', 'Error inesperado: ' . $e->getMessage());
            throw $e; 

        }

    }
    

    /**
     * Update the specified resource in storage.
     */
    public function updatePdf(Request $request, $id)
    {
        try {

            // dd($request->all());
            $validated = $request->validate([
                'documento_pdf' => 'required|file|mimes:pdf,jpeg,png,jpg',
                // 'imagen_ficha' => 'required|image|mimes:jpeg,png,jpg',
            ]);

            $pdfToDel = Garantia::where('id',$id)->first();

            //eliminamos la antigua para crear la nueva
            if (Storage::disk('local')->exists("pdfs/garantias/".$pdfToDel->documento_pdf)) {
                Storage::disk('local')->delete("pdfs/garantias/".$pdfToDel->documento_pdf);
            }

            // PDF
            if ($request->hasFile('documento_pdf')) {
                $pdf = $request->file('documento_pdf');
                $pdfName = (string) Str::uuid().'.'.strtolower($pdf->getClientOriginalExtension());
                // crea la carpeta y guarda (Storage lo hace solo, no uses mkdir)
                Storage::disk('local')->putFileAs("pdfs/garantias", $pdf, $pdfName);
                // guarda SOLO el nombre (como ya haces)
                $validated['documento_pdf'] = $pdfName;
            }

            Garantia::where('id',$id)->update($validated);
            return redirect()->back()->with('successToast', 'PDF actualizado correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            // return redirect()->back()->with('errorToast', 'Error inesperado: ' . $e->getMessage());
            throw $e; 

        }

    }

    public function updateImg(Request $request, $id)
    {
        try {

            // dd($request->all());
            $validated = $request->validate([
                'imagen_ficha' => 'required|image|mimes:jpeg,png,jpg',
            ]);

            $pdfToDel = Garantia::where('id',$id)->first();

            //eliminamos la antigua para crear la nueva
            if (Storage::disk('local')->exists("images/fichas_tecnicas/".$pdfToDel->imagen_ficha)) {
                Storage::disk('local')->delete("images/fichas_tecnicas/".$pdfToDel->imagen_ficha);
            }

            // Imagen
            if ($request->hasFile('imagen_ficha')) {
                $img = $request->file('imagen_ficha');
                $imgName = (string) Str::uuid().'.'.strtolower($img->getClientOriginalExtension());
                Storage::disk('local')->putFileAs("images/fichas_tecnicas", $img, $imgName);
                $validated['imagen_ficha'] = $imgName;
            }

            Garantia::where('id',$id)->update($validated);
            return redirect()->back()->with('successToast', 'Ficha tecnica actualizada correctamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // deja que Laravel/Inertia lo manejen
        } catch (\Illuminate\Database\QueryException $e) {
            // Captura errores de la base de datos y muestra un mensaje amigable
            throw $e; 
            // return redirect()->back()->with('error', 'Error de base de datos: ' . $e->getMessage());
        } catch (\Exception $e) {
            // return redirect()->back()->with('errorToast', 'Error inesperado: ' . $e->getMessage());
            throw $e; 

        }

    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Garantia $garantia)
    {
        //
    }
}
