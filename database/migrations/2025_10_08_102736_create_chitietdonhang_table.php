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
        Schema::create('chitietdonhang', function (Blueprint $table) {
        $table->unsignedBigInteger('IDSP');
        $table->unsignedBigInteger('IDH');
        $table->decimal('DG', 15, 2);
        $table->integer('SL');
        $table->timestamps();
        $table->primary(['IDSP', 'IDH']);
        $table->foreign('IDSP')->references('masp')->on('sanpham');
        $table->foreign('IDH')->references('IDH')->on('donhang');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chitietdonhang');
    }
};
