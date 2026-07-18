<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $recipient = Profile::query()->value('email') ?? config('mail.from.address');

        Mail::to($recipient)->send(new ContactMessage($data));

        return back()->with('success', 'Pesan berhasil dikirim. Terima kasih sudah menghubungi saya.');
    }
}
