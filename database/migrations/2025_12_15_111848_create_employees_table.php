<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('father_name');
            $table->string('mother_name');
            $table->date('birth_date');
            $table->enum('sex',['male','female']);
            $table->date('direct_date');
            $table->foreignId('depart_id')->constrained('departments');
            $table->foreignId('grade_id')->constrained('grads');
            $table->foreignId('cert_id')->constrained('certificates');
            $table->foreignId('jobtit_id')->constrained('jobtitles');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }
}
