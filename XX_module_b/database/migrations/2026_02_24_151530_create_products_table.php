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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        
        $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
        
        $table->string('name_en'); 
        $table->string('name_fr'); 
        $table->text('description_en'); 
        $table->text('description_fr'); 
        
        $table->string('gtin', 14)->unique()->index(); 
        $table->string('brand'); 
        $table->string('country_of_origin'); 
        
        $table->decimal('gross_weight', 8, 3); 
        $table->decimal('net_content_weight', 8, 3); 
        $table->string('weight_unit'); 
        
        $table->string('image_path')->nullable(); 
        $table->boolean('is_hidden')->default(false); 
        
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
