<?php

use App\Enums\InquiryCategory;
use App\Enums\InquiryPriority;
use App\Enums\InquiryStatus;
use App\Enums\LeadStatus;
use App\Enums\SupportTicketStatus;
use App\Models\AutomationRun;
use App\Models\Customer;
use App\Models\Inquiry;
use App\Models\Lead;
use App\Models\SupportTicket;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a customer can have multiple inquiries', function () {
    $customer = Customer::create([
        'name' => 'John Smith',
        'email' => 'john@example.com',
    ]);

    $customer->inquiries()->create([
        'subject' => 'Laptop repair',
        'message' => 'My laptop will not turn on.',
    ]);

    $customer->inquiries()->create([
        'subject' => 'Gaming PC inquiry',
        'message' => 'I want to build a gaming PC.',
    ]);

    expect($customer->inquiries()->count())->toBe(2);
});

test('an inquiry can have a lead and a support ticket', function () {
    $customer = Customer::create([
        'name' => 'John Smith',
        'email' => 'john@example.com',
    ]);

    $inquiry = $customer->inquiries()->create([
        'subject' => 'Laptop repair',
        'message' => 'My laptop will not turn on.',
    ]);

    $lead = Lead::create([
        'inquiry_id' => $inquiry->id,
        'customer_id' => $customer->id,
        'status' => LeadStatus::New,
    ]);

    $ticket = SupportTicket::create([
        'inquiry_id' => $inquiry->id,
        'customer_id' => $customer->id,
        'status' => SupportTicketStatus::Open,
        'priority' => InquiryPriority::Normal,
    ]);

    expect($inquiry->fresh()->lead->id)->toBe($lead->id)
        ->and($inquiry->fresh()->supportTicket->id)->toBe($ticket->id);
});

test('inquiry enum attributes are cast correctly', function () {
    $customer = Customer::create([
        'name' => 'John Smith',
        'email' => 'john@example.com',
    ]);

    $inquiry = $customer->inquiries()->create([
        'subject' => 'Laptop repair',
        'message' => 'My laptop will not turn on.',
        'category' => InquiryCategory::Support,
        'priority' => InquiryPriority::High,
        'status' => InquiryStatus::Pending,
    ]);

    $inquiry = $inquiry->fresh();

    expect($inquiry->category)->toBe(InquiryCategory::Support)
        ->and($inquiry->priority)->toBe(InquiryPriority::High)
        ->and($inquiry->status)->toBe(InquiryStatus::Pending);
});

test('automation run can store and retrieve JSONB payloads', function () {
    $customer = Customer::create([
        'name' => 'John Smith',
        'email' => 'john@example.com',
    ]);

    $inquiry = $customer->inquiries()->create([
        'subject' => 'Laptop repair',
        'message' => 'My laptop will not turn on.',
    ]);

    $run = AutomationRun::create([
        'inquiry_id' => $inquiry->id,
        'workflow_name' => 'classify-inquiry',
        'input_payload' => [
            'message' => 'My laptop will not turn on.',
        ],
        'output_payload' => [
            'category' => 'support',
            'priority' => 'high',
        ],
    ]);

    $run = $run->fresh();

    expect($run->input_payload)->toBe([
        'message' => 'My laptop will not turn on.',
    ])->and($run->output_payload)->toBe([
        'category' => 'support',
        'priority' => 'high',
    ]);
});