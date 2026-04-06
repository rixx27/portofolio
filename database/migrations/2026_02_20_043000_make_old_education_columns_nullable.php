<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('educations', function (Blueprint $table) {
            // Make old columns nullable
            $table->string('school')->nullable()->change();
            $table->string('level')->nullable()->change();
            $table->year('start_year')->nullable()->change();
            $table->year('end_year')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('educations', function (Blueprint $table) {
            // Revert changes
            $table->string('school')->nullable(false)->change();
            $table->string('level')->nullable(false)->change();
            $table->year('start_year')->nullable(false)->change();
            $table->year('end_year')->nullable(false)->change();
        });
    }
};
