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
       Schema::create('giohang', function (Blueprint $table) {
        $table->id();
        $table->string('userid');
        $table->unsignedBigInteger('masp');
        $table->integer('soluong')->default(1);
        $table->timestamps();

        $table->foreign('userid')->references('username')->on('user')->onDelete('cascade');
        $table->foreign('masp')->references('masp')->on('sanpham')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('giohang');
    }
};
