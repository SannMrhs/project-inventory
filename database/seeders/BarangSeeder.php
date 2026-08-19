<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::create([
            'gambar' => 'tehpucuk.jpg',
            'nama_barang' => 'Teh Pucuk',
            'id_jenis' => 1,
            'harga_beli' => 4500,
            'harga_jual' => 5000,
            'stok' => 100
        ]);
    }
}
