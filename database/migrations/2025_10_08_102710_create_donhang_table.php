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
       Schema::create('donhang', function (Blueprint $table) {
        $table->id('IDH');
        $table->string('userid');
        $table->timestamp('thoigianmua')->useCurrent();
        $table->string('userid_sale')->nullable();
        $table->string('trangthai')->default('cho_xac_nhan');
        $table->timestamps();

    $table->foreign('userid')->references('username')->on('user');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donhang');
    }
};
