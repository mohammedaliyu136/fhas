<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function payments()
    {
        $settings = [
            'paystack_active' => Setting::get('paystack_active', '0'),
            'flutterwave_active' => Setting::get('flutterwave_active', '0'),
            'mock_active' => Setting::get('mock_active', '1'),
            'paystack_public_key' => Setting::get('paystack_public_key'),
            'paystack_secret_key' => Setting::get('paystack_secret_key'),
            'flutterwave_public_key' => Setting::get('flutterwave_public_key'),
            'flutterwave_secret_key' => Setting::get('flutterwave_secret_key'),
            'flutterwave_encryption_key' => Setting::get('flutterwave_encryption_key'),
        ];

        return view('admin.settings.payments', compact('settings'));
    }

    public function updatePayments(Request $request)
    {
        $validated = $request->validate([
            'paystack_active' => 'boolean',
            'flutterwave_active' => 'boolean',
            'mock_active' => 'boolean',
            'paystack_public_key' => 'nullable|string',
            'paystack_secret_key' => 'nullable|string',
            'flutterwave_public_key' => 'nullable|string',
            'flutterwave_secret_key' => 'nullable|string',
            'flutterwave_encryption_key' => 'nullable|string',
        ]);

        // Fix toggles (if not present in request, set to 0)
        $toggles = ['paystack_active', 'flutterwave_active', 'mock_active'];
        foreach ($toggles as $toggle) {
            Setting::set($toggle, $request->has($toggle) ? '1' : '0');
        }

        foreach ($validated as $key => $value) {
            if (!in_array($key, $toggles)) {
                Setting::set($key, $value);
            }
        }

        return redirect()->back()->with('success', 'Payment settings updated successfully.');
    }
}
