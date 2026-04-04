<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $schema = config('access.schema');

        Schema::create("{$schema}.nonce_log", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nonce', 20);
            $table->string('device_id', 100);
            $table->dateTime('used_at')->useCurrent();

            $table->index('nonce');
            $table->index('used_at');
        });
    }

    public function down(): void
    {
        $schema = config('access.schema');
        Schema::dropIfExists("{$schema}.nonce_log");
    }
};
