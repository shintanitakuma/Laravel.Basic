<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author_id',
        'comment',
    ];

    /**
     * ユーザー（著者）とのリレーション
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

}