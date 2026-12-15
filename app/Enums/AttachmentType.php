<?php

namespace App\Enums;

enum AttachmentType: string
{
    case Issue = 'issue';
    case Resolution = 'resolution';

    public function label(): string
    {
        return match ($this) {
            self::Issue => __('attachments.type.issue'),
            self::Resolution => __('attachments.type.resolution'),
        };
    }
}
