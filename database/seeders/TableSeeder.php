<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();

        $tables = [];
        for ($i = 0; $i < 20; $i++) {
            $tables[] = [
                'table_number' => 'M' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                'capacity' => $faker->numberBetween(2, 10),
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('tables')->insert($tables);
    }
}
