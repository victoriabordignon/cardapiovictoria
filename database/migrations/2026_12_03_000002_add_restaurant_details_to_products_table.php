<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedSmallInteger('preparation_minutes')->nullable();
            $table->text('ingredients')->nullable();
            $table->text('allergens')->nullable();
            $table->longText('preparation_instructions')->nullable();
            $table->string('image_url')->nullable();
            $table->string('image_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'preparation_minutes',
                'ingredients',
                'allergens',
                'preparation_instructions',
                'image_url',
                'image_path',
            ]);
        });
    }
};
