<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Hkgliforum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'name',
    ];

    public function hkgliforums() : HasMany {
        return $this->hasMany(Hkgliforum::class, 'category_Id', 'id');
    }

    
}
