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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(false)->comment('チーム名');
            $table->foreignId("owner_id")->nullable(false)->constrained('users')->noActionOnDelete()->comment('作成者ユーザーID');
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
        Schema::dropIfExists('teams');
    }
};
