<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('locker_sessions', function (Blueprint $table) {
            $table->string('locker_id')->default('LOKER-01')->after('rfid_uid');
            $table->float('weight')->nullable()->after('has_items');
            $table->string('owner_name')->nullable()->after('rfid_uid');
            $table->string('email')->nullable()->after('owner_name');
        });
    }

    public function down(): void
    {
        Schema::table('locker_sessions', function (Blueprint $table) {
            $table->dropColumn(['locker_id', 'weight', 'owner_name', 'email']);
        });
    }
};
