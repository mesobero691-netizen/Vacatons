<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Vacation extends Model
{
    use HasFactory;
    // protected $guarded = ['id'];
    protected $fillable = [
        'vacation_type_id',
        'employee_id',
        'vacation_num',
        'vacation_date',
        'beg_vacation',
        'vacation_period',
        'status',
    ];

    public function employee()

    {
         return $this->belongsTo(Employee::class,'employee_id');
     }  
     public function vacation_types()

     {
          return $this->belongsTo(VacationType::class,'vacation_type_id');
      }    
}
