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
        Schema::create('logos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name'); // name of the logo
            $table->text('description')->nullable(); // optional description
            $table->string('image'); // path to the logo image
            $table->boolean('is_active')->default(true); // active/inactive
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    
    Schema::table('logos', function (Blueprint $table) {
        $table->dropTimestamps();
    });
    }
};
