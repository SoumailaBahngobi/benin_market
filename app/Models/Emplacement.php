<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Emplacement extends Model
{
    use HasFactory;
    protected $primaryKey = 'idEmplacement';
    
    protected $fillable = ['numero'];
    
   
}
