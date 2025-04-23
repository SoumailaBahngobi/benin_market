<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ville extends Model
{
    use HasFactory;
    protected $primaryKey = 'idVille';
    protected $fillable = ['nomVille'] ;

    public function Marche (): HasMany{
        return $this->hasMany(Ville::class);
    }
}
