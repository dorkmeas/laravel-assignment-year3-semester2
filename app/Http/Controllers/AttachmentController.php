<?php

namespace App\Http\Controllers;

use App\Models\TicketAttachment;
use App\Services\AttachmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttachmentController extends Controller
{
    public function __construct(private AttachmentService $attachments)
    {
    }

    public function show(Request $request, TicketAttachment $attachment): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user && $this->attachments->userCanAccess($attachment, $user), 403);

        abort_unless(Storage::disk('local')->exists($attachment->file_path), 404);

        return Storage::disk('local')->response(
            $attachment->file_path,
            $attachment->original_filename,
            ['Content-Type' => $attachment->mime_type]
        );
    }
}
