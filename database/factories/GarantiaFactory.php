<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Garantia>
 */
class GarantiaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Rutas
        $telfnumber = $this->faker->numerify('6########');
        $pdfSourceDir = base_path('database/seeders/_fixtures/pdfs'); // DEBE existir y tener .pdf
        $ImgSourceDir = base_path('database/seeders/_fixtures/images'); // DEBE existir y tener .pdf
        $pdfTargetDir = storage_path("app/pdfs/garantias");               // destino
        $imgTargetDir = storage_path("app/images/fichas_tecnicas");        // destino


        // Crea carpetas destino si no existen
        if (!is_dir($pdfTargetDir)) {
            mkdir($pdfTargetDir, 0755, true);
        }
        if (!is_dir($imgTargetDir)) {
            mkdir($imgTargetDir, 0755, true);
        }

        // documento_pdf: copiar un pdf de fixtures → storage/pdfs/garantias
        $documentoPdf = null;
        if (is_dir($pdfSourceDir)) {
            // Faker copiará un archivo aleatorio del source al target
            // y devolverá el NOMBRE del archivo si $fullPath=false
            $documentoPdf = $this->faker->file($pdfSourceDir, $pdfTargetDir, false);
            // Hazlo opcional al 50% si quieres:
            // if (!$this->faker->boolean()) {
            //     $documentoPdf = null;
            // }
        }

        // imagen: genera imagen local en storage/image/fichas_tecnicas
        $imagen = null ;
        if (is_dir($ImgSourceDir)) {
            // Faker copiará un archivo aleatorio del source al target
            // y devolverá el NOMBRE del archivo si $fullPath=false
            $imagen = $this->faker->file($ImgSourceDir, $imgTargetDir, false);
            
            // Hazlo opcional al 50% si quieres:
            // if (!$this->faker->boolean()) {
            //     $imagen = null;
            // }
        }

        return [
            'proveedor'         => $this->faker->company(),
            'telefono_cliente'  => $telfnumber,
            'nombre_cliente'    => $this->faker->name(),
            'referencia' => $this->faker->bothify('????-####-###???-?#?#?#'),
            'usuario_registra'    => $this->faker->email(),
            'documento_pdf'     => $documentoPdf,    // p.ej. "lorem.pdf" o null
            'imagen_ficha'      => $imagen,          // p.ej. "abc.jpg" o null
            'estado_garantia'   => $this->faker->randomElement(['pendiente','completada','rechazada']),
            'created_at' => $this->faker->dateTimeBetween('2025-01-01', '2025-12-31')->format('Y-m-d H:i:s'),
        ];
    }
}
