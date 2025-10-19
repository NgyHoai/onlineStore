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
        Schema::create('websettings', function (Blueprint $table) {
        $table->id();
        $table->string('logoWeb')->nullable();
        $table->string('tenweb');
        $table->text('mota')->nullable();
        $table->string('fb')->nullable();
        $table->string('yt')->nullable();
        $table->string('linkedin')->nullable();
        $table->string('dc')->nullable();
        $table->text('map')->nullable();
        $table->boolean('trangthai')->default(true);
        $table->string('userid_create')->nullable();
        $table->string('userid_update')->nullable();
        $table->timestamps();

        $table->foreign('userid_create')->references('username')->on('user')->onDelete('set null');
        $table->foreign('userid_update')->references('username')->on('user')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('websitesetting');
    }
};
