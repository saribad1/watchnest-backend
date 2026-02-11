<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovieSeeder extends Seeder
{
    public function run()
    {
        DB::table('movies')->insert([
            [
                'title' => 'Bol',
                'description' => 'A socially impactful Pakistani drama film.',
                'genre_id' => 2,
                'country' => 'Pakistan',
                'language' => 'Urdu',
                'is_premium' => false,
            ],
            [
                'title' => 'Khuda Kay Liye',
                'description' => 'A Pakistani film addressing extremism and identity.',
                'genre_id' => 2,
                'country' => 'Pakistan',
                'language' => 'Urdu',
                'is_premium' => false,
            ],
            [
                'title' => 'Jawani Phir Nahi Ani',
                'description' => 'A popular Pakistani comedy film.',
                'genre_id' => 1,
                'country' => 'Pakistan',
                'language' => 'Urdu',
                'is_premium' => true,
            ],
            [
                'title' => 'Zindagi Tamasha',
                'description' => 'A controversial Pakistani drama film.',
                'genre_id' => 2,
                'country' => 'Pakistan',
                'language' => 'Urdu',
                'is_premium' => true,
            ],
        ]);
    }
}
