<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jobtitle extends Model
{
    use HasFactory;
    protected $fillable = [
        'job_name'
        
    ];
      public function jobtitles()
    {
        return $this->hasMany(Jobtitle::class, 'jobtit_id');
    }     
}
