<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('category');
            $table->integer('price');
            // JANGAN gunakan ->change() di sini
            $table->integer('stock')->default(1); 
            $table->text('description');
            $table->string('condition')->nullable(); 
            $table->text('images')->nullable();
            $table->enum('status', ['aktif', 'tidak aktif', 'draft'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};