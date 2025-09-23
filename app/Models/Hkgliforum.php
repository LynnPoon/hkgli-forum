<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hkgliforum extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'user_Id', 
        'category_Id',
        'thread',
        'post',
        'views',
        'replies',
        'votes',
        'downs'
    ];

    public function category() : BelongsTo {
        return $this->belongsTo(Category::class, 'category_Id', 'id');
    }

    public function user() : BelongsTo {
            return $this->belongsTo(User::class, 'user_Id', 'id');
    }

    public function comments() : HasMany {
        return $this->hasMany(Comment::class, 'hkgliforum_Id', 'id');
    }

    public function forumuserlikes() : HasMany {
        return $this->hasMany(ForumUserLike::class, 'hkgliforum_Id', 'id');
    }
}
