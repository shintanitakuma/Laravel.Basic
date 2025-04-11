<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * 所属企業とのリレーション
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * 著書とのリレーション
     */
    public function books()
    {
        return $this->hasMany(Book::class, 'author_id');
    }
}