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
        Schema::table('answers', function (Blueprint $table) {
            $table->string('key')->nullable()->after('right_answer');
            $table->string('pair_question')->nullable()->after('key');
            $table->string('pair_answer')->nullable()->after('pair_question');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropColumn(['key', 'pair_question', 'pair_answer']);
        });
    }
};
