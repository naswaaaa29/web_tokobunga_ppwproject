<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\custom_options;

class CustomOptionSeeder extends Seeder
{
    public function run(): void
    {
       custom_options::create([
            'id_custom'       => 'FLW001',
            'option_category' => 'flower',
            'custom_name'     => 'Mawar Merah',
            'custom_price'    => 15000,
            'img_option'      => 'mawar_merah.jpg',
            'is_available'    => true,
        ]);
        
        custom_options::create([
            'id_custom'       => 'WRP001',
            'option_category' => 'wrapper',
            'custom_name'     => 'Cellophane Matte Pink',
            'custom_price'    => 10000,
            'img_option'      => 'wrapper_pink.jpg',
            'is_available'    => true,
        ]);

        custom_options::create([
            'id_custom'       => 'RBN001',
            'option_category' => 'ribbon',
            'custom_name'     => 'Pita Satin Gold',
            'custom_price'    => 5000,
            'img_option'      => null,
            'is_available'    => true,
        ]);
    }
}
