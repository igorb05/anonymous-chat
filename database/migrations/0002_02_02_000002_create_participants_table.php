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
        Schema::create('participants', function (Blueprint $table) {
            $table->id()->from(1001);

            $table->string('room_code');
            $table->foreign('room_code')->references('code')->on('rooms')->onDelete('cascade');

            $table->string('session_id'); // вместо user_id
            $table->string('username');

            $table->timestamp('joined_at');
            $table->timestamp('last_seen_at');

            $table->index(['room_code', 'session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
