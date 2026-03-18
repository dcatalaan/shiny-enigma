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
        Schema::create('product', function (Blueprint $table) {
            $table->id('product_id');
            $table->timestamp('created')->nullable();
            $table->unsignedInteger('createdby')->default(0);
            $table->timestamp('updated')->nullable();
            $table->unsignedInteger('updatedby')->default(0);
            $table->char('isactive', 1)->default('Y');
            $table->string('name');
            $table->string('code')->unique();
            $table->string('picture')->nullable();
            $table->unsignedBigInteger('production_line_id');
            $table->foreign('production_line_id')->references('production_line_id')->on('production_line');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
