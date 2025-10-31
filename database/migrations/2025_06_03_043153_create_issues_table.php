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
        Schema::create('issues', function (Blueprint $table) {
            // 主キー
            $table->id();
            // 問題のタイトル
            $table->string('issue_title');
            // 問題の詳細
            $table->text('issue_detail');
            // 解決策
            $table->text('solution');
            // 選択された解決策
            $table->text('selected_solution');
            // ユーザーID (外部キー)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // 作成日時と更新日時
            $table->timestamps();
            // 解決日時
            $table->timestamp('resolved_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
