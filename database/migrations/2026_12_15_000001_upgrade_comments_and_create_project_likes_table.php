<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('contact')->nullable()->change();
            $table->foreignId('user_id')->nullable()->after('project_id')
                ->constrained('users')->cascadeOnDelete();
            $table->json('mention_ids')->nullable()->after('content');
            $table->index(['project_id', 'parent_id']);
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('project_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['project_id', 'user_id']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['notifiable_type', 'notifiable_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('project_likes');

        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['project_id', 'parent_id']);
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropColumn(['user_id', 'mention_ids']);
            $table->string('name')->nullable(false)->change();
            $table->string('contact')->nullable(false)->change();
        });
    }
};
