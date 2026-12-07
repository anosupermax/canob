<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'preferred_country',
        'preferred_course',
        'highest_qualification',
        'message',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'new' => 'blue',
            'contacted' => 'yellow',
            'processing' => 'orange',
            'completed' => 'green',
            default => 'gray',
        };
    }
}
