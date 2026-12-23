<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['values' => Setting::pluck('value', 'key')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(array_fill_keys(array_keys(Setting::FIELDS), 'nullable|string|max:2000'));
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return back()->with('ok', 'Pengaturan tersimpan.');
    }
}
