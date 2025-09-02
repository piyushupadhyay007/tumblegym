<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->enum('membership_type', ['Trial', 'Basic', 'Standard', 'Premium'])->default('Trial');
            $table->date('membership_start_date');
            $table->date('membership_end_date');
            $table->decimal('membership_fee', 10, 2)->default(0);
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'PENDING', 'EXPIRED'])->default('ACTIVE');
            $table->date('last_activity')->nullable();
            $table->text('notes')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('document')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('members');
    }
};
