<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'mobile',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class, 'user_id');
    }

    public function followings(): HasMany
    {
        return $this->hasMany(Follow::class, 'user_id');
    }

    public function followers(): HasMany
    {
        return $this->hasMany(Follow::class, 'following_to_user_id');
    }

    public function story(): HasMany
    {
        return $this->hasMany(Story::class, 'user_id');
    }

    public function followingUsers()
{
    return $this->belongsToMany(User::class, 'follows', 'user_id', 'following_to_user_id');
}

public function comments(): HasMany
{
    return $this->hasMany(Comment::class, 'user_id', 'id');
}

}
