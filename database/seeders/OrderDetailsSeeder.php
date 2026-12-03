<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderDetailsSeeder extends Seeder
{
    public function run(): void
    {
        OrderDetail::create([
            'id_detail'         => 'DTL001',
            'id_order'          => 'ORD001',
            'id_product'        => 'PRD001',
            'id_custom'         => null,
            'item_qty'          => 1,
            'item_price'        => 150000,
            'custom_notes'      => null,
            'greeting_template' => 'birthday_01',
            'greeting_message'  => 'Selamat ulang tahun!',
        ]);

        OrderDetail::create([
            'id_detail'         => 'DTL002',
            'id_order'          => 'ORD002',
            'id_product'        => null,
            'id_custom'         => 'FLW001',
            'item_qty'          => 5,
            'item_price'        => 15000,
            'custom_notes'      => 'Pilih bunga yang paling segar',
            'greeting_template' => null,
            'greeting_message'  => null,
        ]);
    }
}
