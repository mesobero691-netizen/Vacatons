<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $fillable = [
        'depart_name',
        'dept_id'
        
    ];
//       public function departments()
//     {
//        return $this->hasMany(Department::class, 'depart_id');
//    }     
//   public function department()
//   {
//       return $this->belongsTo(Department::class, 'depart_id');
//   }
}
