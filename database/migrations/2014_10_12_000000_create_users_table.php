
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->enum('role', ['admin','user','trainer','executive','center manager','staff','franchise'])->default('user');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('avatar')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('documents')->nullable();
            $table->date('joining_date')->nullable();
            $table->string('shift_start')->nullable();
            $table->string('shift_end')->nullable();
            $table->string('year_of_exp')->nullable();
            $table->string('access_level')->nullable();
            $table->string('specialization')->nullable();
            $table->string('notes')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->unsignedBigInteger('user_id')->nullable();
        });
        Schema::table('users',function (Blueprint $table){
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });

    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
