<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jokes', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key for each joke
            $table->string('title'); // String field for the joke title, required
            $table->text('content'); // Text field for the joke content, required
            $table->timestamps(); // Created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     * This method is called when rolling back the migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('jokes'); // Drop the jokes table if it exists
    }
};
