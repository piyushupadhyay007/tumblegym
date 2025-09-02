<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFranchiseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('franchise', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->date('date_of_birth')->nullable();
            $table->date('opening_date')->nullable();
            $table->time('working_hour_from')->nullable();
            $table->time('working_hour_to')->nullable();
            $table->date('date_of_registration')->nullable();
            $table->string('gender')->nullable();
            $table->text('documents')->nullable();
            $table->text('address')->nullable();
            $table->text('f_address')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->date('receive_date')->nullable();
            $table->string('status');
            $table->string('profile_image')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('franchise', 'role')) {
                $table->unsignedBigInteger('franchise_id')->nullable();
                $table->foreign('franchise_id')
                    ->references('id')
                    ->on('franchise')
                    ->onDelete('cascade');
            }

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('franchise');
    }
}
