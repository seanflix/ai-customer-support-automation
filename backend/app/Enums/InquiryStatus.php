<?php

namespace App\Enums;

enum InquiryStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Processed = 'processed';
    case RequiresReview = 'requires_review';
    case Failed = 'failed';
}