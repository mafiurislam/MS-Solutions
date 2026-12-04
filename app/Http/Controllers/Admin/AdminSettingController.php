<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();
        $adminUser = Auth::user();

        return view('admin.settings.index', compact('settings', 'adminUser'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_title' => 'required|string|max:150',
            'site_tagline' => 'nullable|string|max:255',
            'contact_email' => 'required|email|max:150',
            'contact_phone' => 'required|string|max:40',
            'whatsapp_number' => 'required|string|max:30',
            'contact_address' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|string|max:255',
            'twitter_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|string|max:255',
            'google_business_url' => 'nullable|string|max:255',
            'footer_about' => 'nullable|string|max:2000',
            'copyright_text' => 'nullable|string|max:255',
            'site_logo' => 'nullable|file|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'site_footer_logo' => 'nullable|file|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'site_favicon' => 'nullable|file|mimes:jpeg,png,jpg,webp,svg,ico|max:2048',
        ]);

        // Save text settings
        $textKeys = [
            'site_title',
            'site_tagline',
            'contact_email',
            'contact_phone',
            'contact_address',
            'facebook_url',
            'twitter_url',
            'instagram_url',
            'linkedin_url',
            'google_business_url',
            'footer_about',
            'copyright_text',
        ];

        foreach ($textKeys as $key) {
            if ($request->exists($key)) {
                SiteSetting::set($key, trim((string) $request->input($key)));
            }
        }

        // Normalize WhatsApp number to digits only (e.g. 919382559266)
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', (string) $request->input('whatsapp_number'));
        SiteSetting::set('whatsapp_number', $cleanWhatsapp ?: '919382559266');

        // Handle logo & branding file uploads (File upload only — no image URL inputs)
        $fileKeys = [
            'site_logo' => 'reset_site_logo',
            'site_footer_logo' => 'reset_site_footer_logo',
            'site_favicon' => 'reset_site_favicon',
        ];

        foreach ($fileKeys as $field => $resetField) {
            $existing = SiteSetting::get($field);

            if ($request->boolean($resetField)) {
                if ($existing && ! str_starts_with($existing, 'images/') && ! str_starts_with($existing, 'http')) {
                    Storage::disk('public')->delete($existing);
                }
                SiteSetting::set($field, null, 'branding');
                continue;
            }

            if ($request->hasFile($field)) {
                if ($existing && ! str_starts_with($existing, 'images/') && ! str_starts_with($existing, 'http')) {
                    Storage::disk('public')->delete($existing);
                }
                $storedPath = $request->file($field)->store('branding', 'public');
                SiteSetting::set($field, $storedPath, 'branding');
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Website branding, logo & contact settings updated successfully!');
    }

    public function updateCredentials(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'username' => [
                'required',
                'string',
                'min:3',
                'max:80',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'new_password' => 'nullable|string|min:4|max:100|confirmed',
        ]);

        $user->name = trim($validated['name']);
        $user->username = trim($validated['username']);
        $user->email = trim($validated['email']);

        if (! empty($validated['new_password'])) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        // Keep session fresh
        Auth::login($user);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Admin login username & password updated successfully! Use your new credentials next time you log in.');
    }
}
