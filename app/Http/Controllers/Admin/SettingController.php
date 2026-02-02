<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Facades\Setting;
use App\Models\Setting as SettingModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function index()
    {
        // Group settings by their group
        $settings = Setting::getAllGrouped();

        // Ensure all expected groups exist with default values
        $defaultGroups = ['general', 'contact', 'payment', 'booking'];
        foreach ($defaultGroups as $group) {
            if (!isset($settings[$group])) {
                $settings[$group] = [];
            }
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function edit($id)
    {
        $setting = SettingModel::findOrFail($id);
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $setting = SettingModel::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'value' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Menggunakan service untuk update setting
        Setting::set($setting->key, $request->value, $setting->group, $setting->description);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting has been updated successfully.');
    }

    public function updateGeneral(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update or create each setting using service
        Setting::set('site_name', $request->site_name, 'general');
        Setting::set('site_description', $request->site_description, 'general');
        Setting::set('contact_email', $request->contact_email, 'contact');
        Setting::set('contact_phone', $request->contact_phone, 'contact');
        Setting::set('address', $request->address, 'contact');

        return redirect()->route('admin.settings.index')
            ->with('success', 'General settings have been updated successfully.');
    }

    public function updatePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'payment_instructions' => 'nullable|string',
            'payment_verification_time' => 'required|integer|min:1|max:72',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update or create each setting using service
        Setting::set('bank_name', $request->bank_name, 'payment');
        Setting::set('account_number', $request->account_number, 'payment');
        Setting::set('account_name', $request->account_name, 'payment');
        Setting::set('payment_instructions', $request->payment_instructions, 'payment');
        Setting::set('payment_verification_time', $request->payment_verification_time, 'payment');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Payment settings have been updated successfully.');
    }

    public function updateBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'min_booking_duration' => 'required|integer|min:1',
            'max_booking_duration' => 'required|integer|min:1',
            'booking_confirmation_time' => 'required|integer|min:1|max:72',
            'booking_instructions' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update or create each setting using service
        Setting::set('min_booking_duration', $request->min_booking_duration, 'booking');
        Setting::set('max_booking_duration', $request->max_booking_duration, 'booking');
        Setting::set('booking_confirmation_time', $request->booking_confirmation_time, 'booking');
        Setting::set('booking_instructions', $request->booking_instructions, 'booking');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Booking settings have been updated successfully.');
    }

    public function createSetting()
    {
        return view('admin.settings.create');
    }

    public function storeSetting(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:255|unique:settings,key',
            'value' => 'required|string',
            'group' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Menggunakan service untuk membuat setting baru
        Setting::set($request->key, $request->value, $request->group, $request->description);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting has been created successfully.');
    }

    public function deleteSetting($id)
    {
        $setting = SettingModel::findOrFail($id);

        // Menggunakan service untuk menghapus setting
        Setting::remove($setting->key);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting has been deleted successfully.');
    }
}
