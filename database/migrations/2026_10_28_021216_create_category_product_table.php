<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            // Membuat primary key id_category
            $table->id('id_category');
            
            // Membuat kolom category_name tipe VARCHAR
            $table->string('category_name', 150);
            
            // Membuat kolom description tipe TEXT
            $table->text('description')->nullable();
            
            // Membuat kolom otomatis created_at dan updated_at
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};