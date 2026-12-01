
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_project', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gallery_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['gallery_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_project');
    }
};
