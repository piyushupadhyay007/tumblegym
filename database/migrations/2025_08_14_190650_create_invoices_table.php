<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->foreignId('franchise_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('package_type_id');
            $table->foreign('package_type_id')
                ->references('id')
                ->on('packages_type')
                ->onDelete('cascade');
            $table->unsignedBigInteger('staff_id');
            $table->foreign('staff_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->foreignId('day_id')->nullable()->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('time_id')->nullable();
            $table->foreign('time_id')
                ->references('id')
                ->on('time')
                ->onDelete('cascade');
            $table->unsignedBigInteger('instructor_id');
            $table->foreign('instructor_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            // $table->decimal('registration_fees', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('rate', 10, 2)->default(0);
            $table->string('discount_reason')->nullable();
            $table->string('payment_mode');
            $table->string('payment_details');
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('balance', 10, 2)->default(0);
            $table->string('comments')->nullable();
            $table->enum('status', ['pending', 'paid', 'unpaid', 'overdue', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};
?>