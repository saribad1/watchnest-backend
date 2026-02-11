<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \DB::table('moods')->insert([
        ['name' => 'Happy'],
        ['name' => 'Sad'],
        ['name' => 'Angry'],
        ['name' => 'Excited'],
        ['name' => 'Feeling Low'],
        ['name' => 'Relaxed'],
        ['name' => 'Stressed'],
        ['name' => 'Surprised'],
        ['name' => 'Bored'],
    ]);
}

}
