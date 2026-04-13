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
            Schema::create('heroes', function (Blueprint $table) {
                $table->id();
            $table->string('welcome_text')->default('WELCOME TO');
        $table->string('title');
        $table->string('subtitle')->nullable();
        $table->string('image');
        $table->boolean('is_active')->default(true);
        $table->timestamps(); // ✅ ONLY ONCE
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heroes');
    }
};
