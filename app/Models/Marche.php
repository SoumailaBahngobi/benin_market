<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Emplacement;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Marche extends Model
{
    use HasFactory;

    protected $primaryKey = 'idMarche';
    
    protected $fillable = ['nomMarche','description','capacite','adresse','telephone','image'] ;
    


   public function Emplacement(): HasMany{  
    return $this->hasMany(Emplacement::class);
   }
}
