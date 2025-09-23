<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commentuserlike extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'likestatus', 
        'user_Id',
        'comment_Id'
    ];

    public function comment() : BelongsTo{
        return $this->belongsTo(Hkgliforum::class, 'comment_Id', 'id');
    }

    public function user() : BelongsTo{
            return $this->belongsTo(User::class, 'user_Id', 'id');
    }
}
