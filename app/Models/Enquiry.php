<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'type', 'name', 'phone', 'email', 'qualification', 'batch', 'stream', 'course',
        'message', 'status', 'admin_note', 'ip_address', 'source_url',
    ];

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'converted' => 'Admitted',
        'closed' => 'Closed',
    ];

    public function getStatusBadgeAttribute(): string
    {
        return [
            'new' => 'primary',
            'contacted' => 'warning',
            'converted' => 'success',
            'closed' => 'secondary',
        ][$this->status] ?? 'secondary';
    }
}
