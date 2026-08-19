<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'nama_supplier' => 'PT Adit sopo jarwo',
            'alamat'        => 'Jl. Sadang',
            'no_telp'       => '0898736129',
        ]);
    }
}
