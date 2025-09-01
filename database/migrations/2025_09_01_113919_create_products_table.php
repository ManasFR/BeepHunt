<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name');
            $table->longText('description')->nullable();

            // Media
            $table->string('thumbnail')->nullable(); // local file path
            $table->string('thumbnail_url')->nullable(); // external link
            $table->string('video_link')->nullable();

            // JSON fields
            $table->json('links')->nullable(); // [{label: "Website", url: "https://..."}, ...]
            $table->json('tags')->nullable(); // ["AI", "SaaS", "Productivity"]

            // User relation (optional if you want to connect submitter)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
