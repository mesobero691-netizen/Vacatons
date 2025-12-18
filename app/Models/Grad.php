<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grad extends Model
{
    use HasFactory;
    protected $fillable = [
        'grad_name'
        ];

    public function grad()
    {
        return $this->hasMany(Grad::class, 'grad_id');
    }     
}
