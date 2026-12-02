<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class SettingController extends Controller
{
    function __construct()
    {
        date_default_timezone_set('Asia/Kolkata');
    }

    public function edit()
    {
        $homepageSetting = Setting::where('setting_for', 'homepage')->orderBy('setting_order')->get();
        $contactSetting = Setting::where('setting_for', 'contact')->orderBy('setting_order')->get();
        $globalseoSetting = Setting::where('setting_for', 'globalseo')->orderBy('setting_order')->get();
        $socialSetting = Setting::where('setting_for', 'social')->orderBy('setting_order')->get();
        //echo '<pre>'; print_r($bannerDetail); exit;
        return view('admin.setting.edit')->with([
            'homepageSetting' => $homepageSetting,
            'contactSetting' => $contactSetting,
            'globalseoSetting' => $globalseoSetting,
            'socialSetting' => $socialSetting
        ]);
    }

    public function update(Request $request)
    {
        if ($request->hasFile('settings')) {
            $uploadPath = public_path('/uploads/setting/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            foreach ($request->file('settings') as $key => $image) {
                if ($image && $image->isValid()) {
                    $filename = "IMG-" . time() . '-' . (int) $key . '.' . $image->getClientOriginalExtension();
                    $image->move($uploadPath, $filename);
                    Setting::where("setting_id", (int) $key)->update(["setting_value" => $filename]);
                }
            }
        }

        $settings = $request->input('settings', []);
        if (is_array($settings)) {
            foreach ($settings as $key => $val) {
                if (!$request->hasFile("settings.$key")) {
                    Setting::where("setting_id", (int) $key)->update(["setting_value" => $val]);
                }
            }
        }

        \App\Helpers\SiteHelper::clearSiteCache();
        Session::flash('successMsg', 'Setting updated successfully');
        return response()->json(['redirect_url' => route('setting')]);
    }
}
