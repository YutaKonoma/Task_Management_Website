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
        Schema::create('team_user', function (Blueprint $table) {
            $table->comment('teamsテーブルとusersテーブルの中間テーブル');
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete()->comment('チームID');
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete()->comment('所属ユーザーID');
            $table->tinyInteger('role')->nullable(false)->comment('権限のenum識別子');
            $table->timestamp('created_at')->nullable(false)->useCurrent()->comment('作成日時');
            $table->timestamp('updated_at')->nullable(false)->useCurrent()->useCurrentOnUpdate()->comment('更新日時');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_user');
    }
};
