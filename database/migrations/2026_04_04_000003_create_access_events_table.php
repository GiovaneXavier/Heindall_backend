<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $schema = config('access.schema');

        Schema::create("{$schema}.access_events", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('external_id')->nullable();
            $table->string('reader_device_id', 100);
            $table->string('employee_badge', 20)->nullable();
            $table->string('employee_name', 200)->nullable();
            $table->string('channel', 10);   // NFC | QR | LEGACY
            $table->string('result', 10);    // APPROVED | DENIED
            $table->string('denial_reason', 50)->nullable();
            $table->dateTime('occurred_at');

            $table->unique(['external_id', 'reader_device_id']);
            $table->index('occurred_at');
            $table->index('employee_badge');
        });
    }

    public function down(): void
    {
        $schema = config('access.schema');
        Schema::dropIfExists("{$schema}.access_events");
    }
};
