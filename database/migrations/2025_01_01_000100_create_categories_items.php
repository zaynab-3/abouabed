<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->boolean('active')->default(true);
            $t->string('slug')->unique();
            $t->string('emoji')->nullable();
            $t->integer('sort')->default(0);
            $t->json('name'); // {ar,en,fr}
            $t->timestamps();
        });
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->boolean('active')->default(true);
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->json('name');
            $t->json('description')->nullable();
            $t->integer('price_cents');
            $t->integer('calories')->nullable();
            $t->integer('sort')->default(0);
            $t->string('image_path')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
    }
};
