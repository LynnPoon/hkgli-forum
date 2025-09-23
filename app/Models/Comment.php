<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'comment', 
        'votes',
        'downs',
        'hkgliforum_Id',
        'user_Id',
    ];


    public function hkgliforum() : BelongsTo {
        return $this->belongsTo(Hkgliforum::class, 'hkgliforum_Id', 'id');
    }

    public function user() : BelongsTo {
        return $this->belongsTo(User::class, 'user_Id', 'id');
    }

    public function commentuserlikes() : HasMany{
        return $this->hasMany(CommentUserLike::class, 'comment_Id', 'id');
    }
    
}
