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
        Schema::table('sectors', function (Blueprint $table) {
            $table->string('code')->nullable();
            $table->string('status')->default('active');
            $table->unsignedInteger('sort_order')->default(0);
        });

        DB::table('sectors')->whereNull('code')->select('id')->chunkById(100, function ($sectors) {
            foreach ($sectors as $sector) {
                DB::table('sectors')
                    ->where('id', $sector->id)
                    ->update(['code' => 'SEC-'.str_pad((string) $sector->id, 5, '0', STR_PAD_LEFT)]);
            }
        });

        Schema::table('sectors', function (Blueprint $table) {
            $table->string('code')->nullable(false)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sectors', function (Blueprint $table) {
            $table->dropColumn(['code', 'status', 'sort_order']);
        });
    }
};
