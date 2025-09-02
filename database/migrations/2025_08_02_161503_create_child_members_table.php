<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('child_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->nullable()->constrained('members')->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->integer('age');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('school')->nullable();
            $table->string('grade')->nullable();
            $table->enum('membership_type', ['Trial', 'Basic', 'Standard', 'Premium'])->default('Trial');
            $table->date('membership_start_date')->nullable();
            $table->date('membership_end_date')->nullable();
            $table->decimal('membership_fee', 10, 2)->default(0);
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'PENDING', 'EXPIRED'])->default('ACTIVE');
            $table->date('last_activity')->nullable();
            $table->text('notes')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('guardian_first_name');
            $table->string('guardian_last_name');
            $table->string('relationship');
            $table->string('phone_number');
            $table->string('emergency_contact');
            $table->string('email');
            $table->string('address');
            $table->string('guardian_photo')->nullable();
            $table->string('id_proof')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('child_members');
    }
};
