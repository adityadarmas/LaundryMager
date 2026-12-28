<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateLaundrySettingRequest;
use App\Models\LaundrySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LaundrySettingController extends Controller
{
    public function edit(): View
    {
        $setting = LaundrySetting::query()->first() ?? LaundrySetting::current();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(UpdateLaundrySettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $setting = LaundrySetting::query()->first();

        // Hanya Owner yang boleh mengubah batas maksimal waktu penjemputan kurir.
        if (! $request->user()?->hasGlobalRole('owner')) {
            unset($data['courier_pickup_deadline_minutes']);
        }

        if ($setting) {
            $setting->update($data);
        } else {
            LaundrySetting::create($data);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Tarif dan informasi Laundry Mager berhasil diperbarui.');
    }
}
