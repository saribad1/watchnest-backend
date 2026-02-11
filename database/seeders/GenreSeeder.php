<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \DB::table('genres')->insert([
        ['name' => 'Comedy'],
        ['name' => 'Drama'],
        ['name' => 'Action'],
        ['name' => 'Thriller'],
        ['name' => 'Romance'],
        ['name' => 'Family'],
        ['name' => 'Documentary'],
    ]);
}

}
