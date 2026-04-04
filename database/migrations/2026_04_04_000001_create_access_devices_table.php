<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $schema = config('access.schema');

        Schema::create("{$schema}.access_devices", function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('device_id', 100)->unique();
            $table->string('employee_badge', 20);
            $table->boolean('is_active')->default(true);
            $table->dateTime('registered_at')->useCurrent();
        });
    }

    public function down(): void
    {
        $schema = config('access.schema');
        Schema::dropIfExists("{$schema}.access_devices");
    }
};
