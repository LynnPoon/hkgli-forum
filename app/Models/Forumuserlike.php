<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Forumuserlike extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'likestatus', 
        'user_Id',
        'hkgliforum_Id'
    ];

    public function hkgliforum() : BelongsTo{
        return $this->belongsTo(Hkgliforum::class, 'hkgliforum_Id', 'id');
    }

    public function user() : BelongsTo{
            return $this->belongsTo(User::class, 'user_Id', 'id');
    }
}
