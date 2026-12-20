<?php

namespace App\Enums;

enum InquiryCategory: string
{
    case Sales = 'sales';
    case Support = 'support';
    case General = 'general';
    case Other = 'other';
}