<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds hiring and personal information fields to the users table:
 *  - hiring_date (date, nullable) after 'email'
 *  - dui (string(10), unique, nullable) after 'hiring_date'
 *  - phone_number (string(9), nullable) after 'dui'
 *  - birth_date (date, nullable) after 'phone_number'
 *
 * The down() method removes these columns.
 */

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('hiring_date')->nullable()->after('email');
            $table->string('dui', 10)->unique()->nullable()->after('hiring_date');
            $table->string('phone_number', 9)->nullable()->after('dui');
            $table->date('birth_date')->nullable()->after('phone_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('hiring_date');
            $table->dropColumn('dui');
            $table->dropColumn('phone_number');
            $table->dropColumn('birth_date');
        });
    }
};
