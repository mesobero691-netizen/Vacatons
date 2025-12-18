<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Employee extends Model
{
    use HasFactory;
   

            protected $fillable = [
                'first_name',
                'last_name',
                'father_name',
                'mother_name',
                'birth_date',
                'sex',
                'direct_date',
                'depart_id',
                'grade_id',
                'cert_id',
                'jobtit_id'

            ];
         

    public function department()
   {
        return $this->belongsTo(Department::class,'depart_id');
    }

    public function grad()
    {
        return $this->belongsTo(Grad::class,'grade_id');
    }
    public function certificate()
    {
        return $this->belongsTo(Certificate::class,'cert_id');
    }
  public function jobtitle()
    {
        return $this->belongsTo(Jobtitle::class,'jobtit_id');
    }

    public function vacation()
   {
       return $this->hasMany(Vacation::class, 'id');
   }    


}
