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
        Schema::create('contact', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->string('sdt', 15);
        $table->text('content');
        $table->boolean('trangthai')->default(false);
        $table->string('userid')->nullable();
        $table->timestamps();

    $table->foreign('userid')->references('username')->on('user')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact');
    }
};
