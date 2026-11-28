<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::firstOrCreate(['id' => 1]);

        return view('admin.settings', compact('settings'));
    }

    public function update(UpdateSettingRequest $request)
    {
        $settings = Setting::firstOrCreate(['id' => 1]);
        $validated = $request->validated();

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
            $validated['logo'] = $request->file('logo')->store('settings', 'public');
        }

        $settings->update($validated);

        return back()->with('success', 'تم حفظ الإعدادات بنجاح.');
    }
}
