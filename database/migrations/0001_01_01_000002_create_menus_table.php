<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            // PostgreSQL tidak membuat index otomatis pada foreign key
            $table->foreignId('merchant_id')->index()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('food_type', 100)->index();
            $table->text('description');
            $table->string('photo')->nullable();
            $table->decimal('price', 12, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
