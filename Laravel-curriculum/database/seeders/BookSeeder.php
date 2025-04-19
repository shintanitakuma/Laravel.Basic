<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\User;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // ユーザー一覧を取得
        $users = User::all();

        // 著書データ
        $books = [
            ['title' => 'Laravelで作る実践Webアプリ'],
            ['title' => 'PHPエンジニア入門'],
            ['title' => 'データベース設計の教科書'],
            ['title' => 'モダンJavaScriptの基礎'],
            ['title' => 'Docker超入門'],
            ['title' => 'Vue.jsとLaravelで作るSPA'],
            ['title' => 'テスト駆動開発入門'],
            ['title' => '現場で役立つGit講座'],
            ['title' => 'セキュリティから学ぶWeb開発'],
            ['title' => 'フロントエンドの未来'],
        ];

        // ランダムに著者を割り当てて登録
        foreach ($books as $book) {
            Book::create([
                'title' => $book['title'],
                'author_id' => $users->random()->id,
            ]);
        }
    }
}
