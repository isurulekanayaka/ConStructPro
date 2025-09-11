<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('emp_id');
            $table->string('f_name');
            $table->string('l_name');
            $table->date('dob')->nullable(); // assuming date of birth
            $table->text('address')->nullable();
            $table->string('primary_contact')->nullable();
            $table->string('secondary_contact')->nullable();
            $table->string('nic')->unique();
            $table->text('nic_address')->nullable();
            $table->date('hire_date')->nullable();
            $table->enum('position', ['admin', 'quality_supervisor', 'supervisor'])->default('supervisor');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('profile_img')->nullable();
            $table->string('nic_front_image')->nullable();
            $table->string('nic_back_image')->nullable();
            $table->string('otp')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
