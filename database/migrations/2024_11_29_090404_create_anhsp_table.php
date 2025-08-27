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
        Schema::create('anhsp', function (Blueprint $table) {
            $table->unsignedBigInteger('id'); // Cột id, giống id của bảng products
            $table->string('anh1');
            $table->string('anh2');
            $table->string('anh3');
            $table->string('anh4'); // Cột lưu đường dẫn hoặc tên file ảnh
            $table->timestamps(); // Cột created_at và updated_at

            // Đặt id là khóa chính
            $table->primary('id');

            // Thiết lập khóa ngoại, tham chiếu tới bảng products
            $table->foreign('id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anhsp');
    }
};
