<?php

namespace App\Services;

use App\Enums\InquiryStatus;
use App\Mail\ContactInquiryReplyMail;
use App\Models\ContactInquiry;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ContactInquiryService
{
    /**
     * @param  array{name: string, email: string, message: string}  $data
     */
    public function submit(array $data): ContactInquiry
    {
        return ContactInquiry::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
            'status' => InquiryStatus::Pending,
        ]);
    }

    public function reply(ContactInquiry $inquiry, User $admin, string $replyMessage): ContactInquiry
    {
        $inquiry->update([
            'admin_reply' => $replyMessage,
            'status' => InquiryStatus::Replied,
            'replied_by' => $admin->id,
            'replied_at' => now(),
        ]);

        $freshInquiry = $inquiry->fresh('replier');

        Mail::to($freshInquiry->email)->send(new ContactInquiryReplyMail($freshInquiry));

        return $freshInquiry;
    }
}
