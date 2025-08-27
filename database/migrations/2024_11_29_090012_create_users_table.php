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
            $table->id(); // Tự động tạo khóa chính ID
            $table->string('name'); // Cột tên
            $table->string('email'); // Cột email, giá trị duy nhất
            $table->string('password'); // Cột mật khẩu
            $table->rememberToken(); // Cột remember_token
            $table->string('role')->default('user'); // Cột vai trò, mặc định là 'user'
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
