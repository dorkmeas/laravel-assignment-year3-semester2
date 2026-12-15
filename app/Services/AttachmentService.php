<?php

namespace App\Services;

use App\Enums\AttachmentType;
use App\Models\Ticket;
use App\Models\TicketAttachment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class AttachmentService
{
    public const MAX_SIZE_BYTES = 5 * 1024 * 1024;

    public const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public function store(
        Ticket $ticket,
        UploadedFile $file,
        User $uploader,
        AttachmentType $type = AttachmentType::Issue
    ): TicketAttachment {
        if (! in_array($file->getMimeType(), self::ALLOWED_MIMES, true)) {
            throw new InvalidArgumentException(__('attachments.errors.invalid_type'));
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new InvalidArgumentException(__('attachments.errors.too_large'));
        }

        $ext = $file->guessExtension() ?: 'bin';
        $safeName = Str::uuid()->toString().'.'.$ext;
        $path = "ticket-attachments/{$ticket->id}/{$safeName}";

        Storage::disk('local')->put($path, file_get_contents($file->getRealPath()));

        return TicketAttachment::create([
            'ticket_id' => $ticket->id,
            'uploaded_by' => $uploader->id,
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'attachment_type' => $type->value,
        ]);
    }

    public function userCanAccess(TicketAttachment $attachment, User $user): bool
    {
        $ticket = $attachment->ticket;

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }

        if ($user->isStudent() && (int) $ticket->student_id === (int) $user->id) {
            return true;
        }

        if ($user->isStaff() && (int) $ticket->assigned_to === (int) $user->id) {
            return true;
        }

        return false;
    }
}
