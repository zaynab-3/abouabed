<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('sum_cents')->default(0);
            $t->foreignId('branch_id')->constrained()->restrictOnDelete();
            $t->uuid('reference')->unique();
            $t->string('channel')->default('web_whatsapp');
            $t->string('status')->default('new');
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('item_id')->nullable();
            $t->json('name_snapshot');
            $t->integer('price_snapshot');
            $t->integer('qty');
            $t->integer('subtotal_cents');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
