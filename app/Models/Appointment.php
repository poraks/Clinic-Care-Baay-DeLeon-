<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'doctor_name',
        'appointment_date',
        'medical_notes',
        'status',
        'cancellation_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function medicalNotes(): Attribute
    {
        return Attribute::make(
            get: function (?string $value) {
                if (blank($value)) {
                    return 'No notes provided';
                }

                if (str_starts_with($value, 'eyJpdiI6')) {
                    try {
                        return Crypt::decryptString($value);
                    } catch (DecryptException $e) {
                        return '[Encrypted with previous APP_KEY]';
                    }
                }

                return $value;
            },
        );
    }
}