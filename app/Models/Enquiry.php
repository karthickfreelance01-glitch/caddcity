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

    /** Reference shown to the student after submitting, e.g. CC-00042 */
    public function getReferenceAttribute(): string
    {
        return 'CC-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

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
