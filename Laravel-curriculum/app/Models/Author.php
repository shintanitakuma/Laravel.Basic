<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Book;

class Author extends Model
{
    use HasFactory;

    // ホワイトリスト方式で保存可能な属性を指定
    protected $fillable = [
        'name',
    ];

    /**
     * 著者が書いた著書（1対多のリレーション）
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}