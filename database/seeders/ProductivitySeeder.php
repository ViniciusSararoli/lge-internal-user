<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lines = [
            'Geladeira',
            'Máquina de Lavar',
            'TV',
            'Ar-Condicionado',
        ];

        // Inserir um registro resumido por linha para Janeiro/2026
        foreach ($lines as $line) {
            DB::table('productivities')->insert([
                'product_line' => $line,
                'produced' => rand(800, 2000),
                'defects' => rand(5, 120),
                'production_date' => Carbon::create(2026, 1, 31)->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
