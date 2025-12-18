<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVacationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vacations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vacation_type_id')->constrained('vacation_types');
            $table->foreignId('employee_id')->constrained('employees');
            $table->string('vacation_num')->unique();
            $table->date('vacation_date');
            $table->date('beg_vacation');
            $table->integer('vacation_period');
            $table->enum('status',['accept','refuse','pending'])->default('pending');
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
        Schema::dropIfExists('vacations');
    }
}
