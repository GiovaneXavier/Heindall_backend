<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $schema = config('access.schema');

        Schema::create("{$schema}.access_systems", function (Blueprint $table) {
            $table->string('id', 50)->primary();
            $table->string('name', 200);
            $table->string('card_color', 7)->default('#1976D2');
            $table->boolean('is_active')->default(true);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        $schema = config('access.schema');
        Schema::dropIfExists("{$schema}.access_systems");
    }
};
