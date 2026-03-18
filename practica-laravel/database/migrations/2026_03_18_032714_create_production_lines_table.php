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
        Schema::create('production_line', function (Blueprint $table) {
            $table->id('production_line_id');
            $table->timestamp('created')->nullable();
            $table->unsignedInteger('createdby')->default(0);
            $table->timestamp('updated')->nullable();
            $table->unsignedInteger('updatedby')->default(0);
            $table->char('isactive', 1)->default('Y');
            $table->string('name');
            $table->text('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_line');
    }
};
