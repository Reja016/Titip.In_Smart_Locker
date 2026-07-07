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
        Schema::create('locker_sessions', function (Blueprint $table) {
            $table->id();

            $table->string('rfid_uid');
            $table->boolean('is_locked')->default(false);
            $table->boolean('has_items')->default(false);
            $table->integer('email_notified')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locker_sessions');
    }
};
