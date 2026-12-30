<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->json('name');
            $t->json('address')->nullable();
            $t->string('phone')->nullable();
            $t->string('whatsapp')->nullable();
            $t->string('map')->nullable();
            $t->boolean('active')->default(true);
            $t->integer('sort')->default(0);
            $t->timestamps();
        });
        Schema::create('hidden_items', function (Blueprint $t) {
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('item_id')->constrained()->cascadeOnDelete();
            $t->primary(['branch_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hidden_items');
        Schema::dropIfExists('branches');
    }
};
