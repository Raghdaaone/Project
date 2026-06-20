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
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('id');
          $table->string('avatar')->nullable()->after('google_id');
            $table->string('reset_token', 64)->nullable()->after('avatar');
            $table->timestamp('reset_token_expires_at')->nullable()->after('reset_token');
          


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
 $table->dropColumn([
            
               'google_id', 'avatar', 'reset_token', 'reset_token_expires_at',
            ]);        });
    }
};
