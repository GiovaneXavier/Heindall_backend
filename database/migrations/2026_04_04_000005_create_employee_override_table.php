<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $schema = config('access.schema');

        Schema::create("{$schema}.employee_override", function (Blueprint $table) {
            $table->string('employee_badge', 20)->primary();
            $table->boolean('is_blocked')->default(false);
            $table->dateTime('blocked_at')->nullable();
            $table->string('blocked_reason', 500)->nullable();
        });
    }

    public function down(): void
    {
        $schema = config('access.schema');
        Schema::dropIfExists("{$schema}.employee_override");
    }
};
