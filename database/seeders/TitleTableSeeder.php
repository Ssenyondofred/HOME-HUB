<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Title;

class TitleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         //
         $titles = [
            'Mr',
            'Mrs',
            'Eng',
            'Ms',
            'Rev',
            'Sir',
            'Prof',
            'Dr',
            'Snr'
        ];

        foreach ($titles as $title) {
            Title::create(['name' => $title]);
        }
    }
}
