<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('remember_token');
            $table->string('hobby')->nullable()->after('date_of_birth');
            $table->string('favorite_food')->nullable()->after('hobby');
            $table->string('avatar_path')->nullable()->after('favorite_food');
            $table->string('dream')->nullable()->after('avatar_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'hobby',
                'favorite_food',
                'avatar_path',
                'dream',
            ]);
        });
    }
};
