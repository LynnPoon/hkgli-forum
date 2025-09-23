<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Hkgliforum;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function Hkgliforums() : HasMany {
        return $this->hasMany(Hkgliforum::class, 'user_Id', 'id');
    }

    public function Comments() : HasMany {
        return $this->hasMany(Comment::class, 'user_Id', 'id');
    }

    public function forumuserlikes() : HasMany {
        return $this->hasMany(ForumUserLike::class, 'user_Id', 'id');
    }

    public function commentuserlikes() : HasMany{
        return $this->hasMany(CommentUserLike::class, 'user_Id', 'id');
    }

    public function friends() : HasMany{
        return $this->hasMany(Friend::class, 'user_Id', 'id');    
    }
}
