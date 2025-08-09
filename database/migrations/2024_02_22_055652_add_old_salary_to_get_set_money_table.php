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
        Schema::table('get_set_money', function (Blueprint $table) {
            $table->string('old_salary')->default(0);
            $table->string('new_salary')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('get_set_money', function (Blueprint $table) {
            $table->dropColumn('new_salary');
            $table->dropColumn('old_salary');
        });
    }
};
