<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('educations', function (Blueprint $table) {
            $table->string('institution')->after('id')->nullable();
            $table->string('degree')->after('institution')->nullable();
            $table->string('year_start')->after('degree')->nullable();
            $table->string('year_end')->after('year_start')->nullable();
            $table->text('description')->after('year_end')->nullable();
            $table->integer('order')->after('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('educations', function (Blueprint $table) {
            $table->dropColumn(['institution', 'degree', 'year_start', 'year_end', 'description', 'order']);
        });
    }
};
