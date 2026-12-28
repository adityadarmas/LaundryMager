<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return redirect()
            ->to(route('home').'#kontak')
            ->with('contact_success', 'Pesan Anda sudah diterima. Tim Laundry Mager akan segera menghubungi nomor yang Anda cantumkan.');
    }
}
