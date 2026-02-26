<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if the column exists
        if (Schema::hasColumn('users', 'uid')) {
            // Column exists - make it nullable with default value
            Schema::table('users', function (Blueprint $table) {
                $table->string('uid')->nullable()->default(null)->change();
            });
        } else {
            // Column doesn't exist - add it as nullable
            Schema::table('users', function (Blueprint $table) {
                $table->string('uid')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Optional: Remove the column if needed
        // Schema::table('users', function (Blueprint $table) {
        //     $table->dropColumn('uid');
        // });
    }
};
