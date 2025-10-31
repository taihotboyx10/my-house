<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Thêm cột nickname vào bảng users
     */
    public function up(): void
    {
        // usersテーブルにnicknameカラムを追加
        Schema::table('users', function (Blueprint $table) {
            $table->string('nickname')->nullable()->after('name');
        });
    }

    /**
     * Xóa cột nickname khi rollback
     */
    public function down(): void
    {
        // usersテーブルからnicknameカラムを削除
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nickname');
        });
    }
};