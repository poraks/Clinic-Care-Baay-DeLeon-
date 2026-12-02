<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization');
            $table->string('schedule')->default('Mon–Fri, 08:00 AM – 05:00 PM');
            $table->string('room')->nullable();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // Pre-populate existing doctors so current records and choices remain intact
        DB::table('doctors')->insert([
            [
                'name' => 'Dr. Jose Rizal',
                'specialization' => 'General Medicine & Ophthalmology',
                'schedule' => 'Mon, Wed, Fri • 08:00 AM – 05:00 PM',
                'room' => 'Room 101',
                'bio' => 'Senior attending physician specializing in comprehensive primary care, diagnostics, and eye health.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Emilio Aguinaldo',
                'specialization' => 'Internal Medicine',
                'schedule' => 'Tue, Thu • 08:00 AM – 04:00 PM',
                'room' => 'Room 102',
                'bio' => 'Board-certified internist focusing on adult preventive medicine, hypertension, and chronic care.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Kyve Calimpusan',
                'specialization' => 'Family Medicine & Pediatrics',
                'schedule' => 'Mon–Sat • 09:00 AM – 05:00 PM',
                'room' => 'Room 103',
                'bio' => 'Dedicated family physician providing outpatient consultations for children, adults, and seniors.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};