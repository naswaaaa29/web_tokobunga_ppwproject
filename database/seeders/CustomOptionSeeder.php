<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\custom_options;

class CustomOptionSeeder extends Seeder
{
    public function run(): void
    {
        $this->copySeedImages();

        $flowers = [
            ['mawar', 'Mawar Merah', 'Melambangkan cinta dan gairah.', 'flower-mawar-merah.png'],
            ['mawar', 'Mawar Merah Muda', 'Kesan lembut dan manis.', 'flower-mawar-pink.png'],
            ['tulip', 'Tulip Putih', 'Ketulusan dan kedamaian.', 'flower-tulip-putih.png'],
            ['tulip', 'Tulip Kuning', 'Keceriaan dan persahabatan.', 'flower-tulip-kuning.png'],
            ['lily', 'Lily Putih', 'Kesucian dan kemurnian.', 'flower-lily-putih.png'],
            ['lily', 'Lily Merah', 'Cinta yang mendalam.', 'flower-lily-merah.png'],
            ['anggrek', 'Anggrek Ungu', 'Keanggunan dan kemewahan.', 'flower-anggrek-ungu.png'],
            ['anggrek', 'Anggrek Putih', 'Kesucian dan keindahan.', 'flower-anggrek-putih.png'],
        ];

        $i = 1;
        foreach ($flowers as [$cat, $name, $desc, $img]) {
            custom_options::create([
                'id_custom'       => 'FLW' . str_pad($i++, 3, '0', STR_PAD_LEFT),
                'option_category' => 'flower',
                'flower_category' => $cat,
                'custom_name'     => $name,
                'description'     => $desc,
                'custom_price'    => 15000, // harga per tangkai, sesuaikan
                'img_option'      => $img,
                'is_available'    => true,
            ]);
        }
    }

    private function copySeedImages(): void
    {
        $source = database_path('seeders/seed_images');
        $dest   = public_path('images');
        if (!File::exists($source)) return;
        if (!File::exists($dest)) File::makeDirectory($dest, 0755, true);
        foreach (File::files($source) as $file) {
            $target = $dest . DIRECTORY_SEPARATOR . $file->getFilename();
            if (!File::exists($target)) File::copy($file->getPathname(), $target);
        }
    }
}