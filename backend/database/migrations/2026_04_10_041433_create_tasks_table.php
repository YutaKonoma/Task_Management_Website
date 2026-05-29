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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete()->comment('プロジェクトID');
            $table->string('title')->nullable(false)->comment('タスク名');
            $table->text('description')->nullable()->comment('タスク概要');
            $table->tinyInteger('status')->nullable(false)->comment('状態のenum識別子');
            $table->tinyInteger('priority')->nullable(false)->comment('優先度のenum識別子');
            $table->foreignId('assigned_to')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete()->comment('担当ユーザーid');
            $table->foreignId('created_by')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete()->comment('タスク作成ユーザーid');
            $table->timestamp('due_date')->nullable(false)->useCurrent()->comment('期限日時');
            $table->tinyInteger('order')->nullable(false)->useCurrent()->comment('並び替え');
            $table->timestamp('created_at')->nullable(false)->useCurrent()->comment('作成日時');
            $table->timestamp('updated_at')->nullable(false)->useCurrent()->useCurrentOnUpdate()->comment('更新日時');
            $table->softDeletes('deleted_at')->comment('削除日時');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
