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
      Schema::create('sanpham', function (Blueprint $table) {
    $table->id('masp');
    $table->string('ten');
    $table->decimal('gia', 15, 2);
    $table->decimal('giakm', 15, 2)->nullable();
    $table->text('hinh')->nullable();
    $table->text('mota')->nullable();
    $table->unsignedBigInteger('madm'); // PHẢI LÀ unsignedBigInteger
    $table->string('tags')->nullable();
    $table->boolean('trangthai')->default(true);
    $table->string('userid')->nullable();
    $table->string('loai')->nullable();
    $table->timestamps();

    $table->foreign('madm')->references('id')->on('danhmuc')->onDelete('cascade');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sanpham');
    }
};
