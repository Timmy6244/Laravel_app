<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;
    protected $fillable = ['name'];
    protected $table = 'tags';
    public function fowls(){
        return $this->belongsToMany(Fowl::class, relatedPivotKey: 'fowl_id');
    }
}