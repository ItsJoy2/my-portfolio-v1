<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->string('guest_name', 120)->nullable()->after('guest_identifier');
        });

        DB::table('conversations')
            ->where('status', 'pending_human')
            ->update(['status' => 'human_requested']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('conversations')
            ->where('status', 'human_requested')
            ->update(['status' => 'pending_human']);

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn('guest_name');
        });
    }
};
