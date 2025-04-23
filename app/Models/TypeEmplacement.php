<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class TypeEmplacement extends Model
{
    use HasFactory;
    protected $primaryKey = 'idTypeEmplacement';
protected $fillable = ['libelle'];

public function emplacements(){
    return $this->hasMany(Emplacement::class);
}
}
