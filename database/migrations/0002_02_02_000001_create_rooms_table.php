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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id()->from(1001);

            $table->string('code', 8)->unique(); // уникальный код комнаты
            $table->string('name')->nullable();
            $table->string('password')->nullable();

            $table->timestamp('expires_at')->nullable();
            $table->integer('message_limit')->default(1000);

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
