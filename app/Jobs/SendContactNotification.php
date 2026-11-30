<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $contactId
    ) {}

    public function handle(): void
    {
        $contact = Contact::find($this->contactId);

        if (!$contact) {
            return;
        }

        Log::info('Pesan contact baru diterima', [
            'contact_id' => $contact->id,
            'name' => $contact->name,
            'email' => $contact->email,
            'subject' => $contact->subject,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Job SendContactNotification gagal diproses', [
            'contact_id' => $this->contactId,
            'error' => $exception->getMessage(),
        ]);
    }

}
