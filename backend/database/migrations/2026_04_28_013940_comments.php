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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete()->comment('タスクID');
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete()->comment('作成者ユーザーID');
            $table->text('content')->nullable(false)->comment('コメント内容');
            $table->timestamp('created_at')->nullable(false)->useCurrent()->comment('作成日時');
            $table->timestamp('updated_at')->nullable(false)->useCurrent()->useCurrentOnUpdate()->comment('更新日時');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
