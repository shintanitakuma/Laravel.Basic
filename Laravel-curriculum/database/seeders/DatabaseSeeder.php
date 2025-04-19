<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash; // Hashファサードのインポート
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // companiesテーブルのシーディング
        $this->call(CompaniesTableSeeder::class);

        // usersテーブルのシーディング（ユーザー10名を登録）
        $this->call(UserSeeder::class);

        // Bookテーブルのシーディング（ユーザー10名を登録）
        $this->call(BookSeeder::class);

        $this->call(AuthorSeeder::class);

        // 既存データがない場合のみ「Test User」を作成
        User::firstOrCreate(
['email' => 'test@example.com'], // emailが重複していないか確認
    [
                'name' => 'Test User',
                'email' => 'test@example.com', // 確実に同じメールアドレスを使用
                'password' => Hash::make('password'), // パスワードを暗号化
            ]
        );
    }
}
