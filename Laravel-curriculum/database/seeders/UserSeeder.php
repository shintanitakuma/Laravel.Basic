<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 会社を先に登録
        $companyAAA = Company::firstOrCreate(['name' => '株式会社AAA']);
        $companyBBB = Company::firstOrCreate(['name' => '株式会社BBB']);
        $companyCCC = Company::firstOrCreate(['name' => '株式会社CCC']);

        // ユーザーを登録
        $users = [
            ['name' => 'Dr.Erick Hettinger',     'company' => $companyCCC],
            ['name' => 'Ella Schaden',           'company' => $companyCCC],
            ['name' => 'Kari Bins',              'company' => $companyAAA],
            ['name' => 'Randal Stamm Sr.',       'company' => $companyBBB],
            ['name' => 'Daphne Rolfson',         'company' => $companyCCC],
            ['name' => 'Eva Breitenberg',        'company' => $companyCCC],
            ['name' => 'Chelsie Runolfsson',     'company' => $companyAAA],
            ['name' => 'Laurie Bradtke',         'company' => $companyCCC],
            ['name' => 'Mr.Dexter Murray Ⅱ',     'company' => $companyCCC],
            ['name' => 'Miss Ophelia Strosin',   'company' => $companyBBB],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => uniqid() . '@example.com', // ダミーメール
                'password' => bcrypt('password'), // ダミーパスワード
                'company_id' => $user['company']->id,
            ]);
        }
    }
}