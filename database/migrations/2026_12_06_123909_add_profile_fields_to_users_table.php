<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('country_code', 20);
            $table->string('province', 150)->nullable();
            $table->json('ethnicities')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('role', 30)->default('member');
            $table->boolean('newsletter_opt_in')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'country_code',
                'province',
                'ethnicities',
                'birth_date',
                'role',
                'newsletter_opt_in',
            ]);
        });
    }
};
