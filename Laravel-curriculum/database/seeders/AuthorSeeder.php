<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create(['name' => '村上 春樹']);
        Author::create(['name' => '東野 圭吾']);
        Author::create(['name' => '夏目 漱石']);
    }
}
