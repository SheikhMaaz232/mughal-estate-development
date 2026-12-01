<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_attendance_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->constrained('attendance_devices')->cascadeOnDelete();
            $table->string('device_user_id');
            $table->timestamps();

            $table->unique(['employee_id', 'device_id']);
            $table->unique(['device_id', 'device_user_id']);
        });

        DB::table('employees')
            ->whereNotNull('device_id')
            ->whereNotNull('device_user_id')
            ->orderBy('id')
            ->chunkById(500, function ($employees): void {
                foreach ($employees as $employee) {
                    DB::table('employee_attendance_devices')->insertOrIgnore([
                        'employee_id' => $employee->id,
                        'device_id' => $employee->device_id,
                        'device_user_id' => $employee->device_user_id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_attendance_devices');
    }
};
