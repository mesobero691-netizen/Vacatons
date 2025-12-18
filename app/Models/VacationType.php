<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VacationType extends Model
{
    use HasFactory;
    protected $fillable = [
        'vac_type'
    ];
   public function vacation()
    {
        return $this->hasMany(Vacation::class, 'vacation_type_id');
    }    
}
