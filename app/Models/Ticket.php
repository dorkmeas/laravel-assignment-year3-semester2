<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'student_id',
        'category_id',
        'assigned_to',
        'assigned_by',
        'title',
        'description',
        'location',
        'status',
        'submitted_at',
        'assigned_at',
        'resolved_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'submitted_at' => 'datetime',
            'assigned_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function issueAttachments(): HasMany
    {
        return $this->attachments()->where('attachment_type', 'issue');
    }

    public function resolutionAttachments(): HasMany
    {
        return $this->attachments()->where('attachment_type', 'resolution');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(TicketStatusHistory::class)->orderBy('created_at');
    }

    public function isOverdue(int $days = 7): bool
    {
        if (in_array($this->status, [TicketStatus::Resolved, TicketStatus::Closed], true)) {
            return false;
        }

        $from = $this->submitted_at ?? $this->created_at;

        return $from && $from->lt(now()->subDays($days));
    }

    public function scopeStatus($query, TicketStatus|string $status)
    {
        $value = $status instanceof TicketStatus ? $status->value : $status;

        return $query->where('status', $value);
    }

    public function scopeForStudent($query, int $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeAssignedTo($query, int $staffId)
    {
        return $query->where('assigned_to', $staffId);
    }
}
