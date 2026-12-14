<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\MobilePage;
use App\Services\FileUploadService;

class SettingController extends Controller
{
    function updatesetting(){
        $data['setting']=Settings::all();
        return view('admin.settings.create',$data);
    }

    public function settingsupdate(Request $request,FileUploadService $fileService)
    {
        $request->validate([
            'web_home_video' => 'nullable|mimes:mp4|max:5120',
            'mob_home_video' => 'nullable|mimes:mp4|max:1024',
            "home_third_section" => 'nullable',
            "home_fourth_section" => 'nullable',
            "home_six_section" => 'nullable',
            "home_six_section_mob" => 'nullable',
            "home_seven_section" => 'nullable',
            "home_seven_section_mob" => 'nullable',
            "home_eight_section" => 'nullable',
        ]);

        if ($request->hasFile('web_home_video')) {
            $video =$fileService->uploadSingle($request->file('web_home_video'), 'settings');

            Settings::updateOrCreate(
                ['key' => 'web_home_video'],
                ['value' => $video]
            );
        }

        if ($request->hasFile('mob_home_video')) {
            $mobVideo =$fileService->uploadSingle($request->file('mob_home_video'), 'settings');
       
            Settings::updateOrCreate(
                ['key' => 'mob_home_video'],
                ['value' => $mobVideo]
            );
        }

        if($request->home_third_section){
            Settings::updateOrCreate(
                ['key' => 'home_third_section'],
                ['value' => $request->home_third_section]
            );
        }

        if($request->home_fourth_section){
            Settings::updateOrCreate(
                ['key' => 'home_fourth_section'],
                ['value' => $request->home_fourth_section]
            );
        }

        if($request->hasFile('home_six_section')){
            $images =$fileService->uploadSingle($request->file('home_six_section'), 'settings');

            Settings::updateOrCreate(
                ['key' => 'home_six_section'],
                ['value' => $images]
            );
        }

        if($request->hasFile('home_six_section_mob')){
            $images =$fileService->uploadSingle($request->file('home_six_section_mob'), 'settings');

            Settings::updateOrCreate(
                ['key' => 'home_six_section_mob'],
                ['value' => $images]
            );
        }

        if($request->hasFile('home_seven_section')){
            $images =$fileService->uploadSingle($request->file('home_seven_section'), 'settings');

            Settings::updateOrCreate(
                ['key' => 'home_seven_section'],
                ['value' => $images]
            );
        }

        if($request->hasFile('home_seven_section_mob')){
            $images =$fileService->uploadSingle($request->file('home_seven_section_mob'), 'settings');

            Settings::updateOrCreate(
                ['key' => 'home_seven_section_mob'],
                ['value' => $images]
            );
        }

        if($request->home_eight_section){
            Settings::updateOrCreate(
                ['key' => 'home_eight_section'],
                ['value' => $request->home_eight_section]
            );
        }

        return back()->with('success', 'Settings Updated');
    }

    public function mobilefirstpage(){
        $data['setting']=MobilePage::first();
        return view('admin.settings.mobilefirstpage',$data);
    }

    public function mobileupdate(Request $request,FileUploadService $fileService){
        $request->validate([
            'title' => 'required|string',
            'first_image' => 'nullable|image|mimes:jpeg,png,jpg|dimensions:width=157,height=185',
            'second_image' => 'nullable|image|mimes:jpeg,png,jpg|dimensions:width=157,height=218',
            'third_image' => 'nullable|image|mimes:jpeg,png,jpg|dimensions:width=157,height=218',
        ]);

        $setting = MobilePage::first();
        $setting->title = $request->title;

        if ($request->hasFile('first_image')) {
            $firstImage = $fileService->uploadSingle($request->file('first_image'), 'mobile_pages');
            $setting->first_image = $firstImage;
        }

        if ($request->hasFile('second_image')) {
            $secondImage = $fileService->uploadSingle($request->file('second_image'), 'mobile_pages');
            $setting->second_image = $secondImage;
        }

        if ($request->hasFile('third_image')) {
            $thirdImage = $fileService->uploadSingle($request->file('third_image'), 'mobile_pages');
            $setting->third_image = $thirdImage;
        }

        $setting->save();

        return back()->with('success', 'Mobile First Page Updated');
    }

    function settingmobile(Request $request){
       $data['setting'] = Settings::whereIn('key', ['mobile_collection_first', 'mobile_collection_secound', 'mobile_collection_third','mobile_collection_four','mobile_collection_five','mobile_collection_sex','mobile_banner_solt_first','mobile_banner_solt_secound','mobile_banner_solt_third'])->get();

        return view('admin.settings.mobile',$data);
    }

    public function settingmobileupdate(Request $request,FileUploadService $fileService)
    {
        $request->validate([
            'mobile_collection_first'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'mobile_collection_secound' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'mobile_collection_third'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'mobile_collection_four'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'mobile_collection_five'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'mobile_collection_sex'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'mobile_banner_solt_first'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'mobile_banner_solt_secound' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'mobile_banner_solt_third'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

       $images = [
            'mobile_collection_first',
            'mobile_collection_secound',
            'mobile_collection_third',
            'mobile_collection_four',
            'mobile_collection_five',
            'mobile_collection_sex',
            'mobile_banner_solt_first',
            'mobile_banner_solt_secound',
            'mobile_banner_solt_third',
        ];

        foreach ($images as $key) {

            if ($request->hasFile($key)) {

                $path = $fileService->uploadSingle(
                    $request->file($key),
                    'mobile_pages'
                );

                Settings::updateOrCreate(
                    ['key' => $key],
                    ['value' => $path]
                );
            }
        }

        return redirect()->back()->with('success', 'Mobile settings updated successfully!');
    }

    function annoucementbar(){
        $data['setting'] = Settings::where('key', 'mobile_annoucementbar')->first();

        return view('admin.settings.annoucementbar',$data);
    }

    public function annoucementbarupdate(Request $request)
    {
        $request->validate([
            'mobile_annoucementbar' => 'nullable|string'
        ]);

        Settings::updateOrCreate(
            ['key' => 'mobile_annoucementbar'],
            ['value' => $request->mobile_annoucementbar]
        );

        return redirect()->back()->with('success', 'Mobile Announcement Bar updated successfully.');
    }
}
