<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Parameter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpParser\Builder\Param;

class HomeController extends Controller
{
    public function index()
    {
      $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $data = [12, 19, 3, 5, 2, 3, 8, 12, 15, 10, 5, 7];
    $data2 = [5, 15, 8, 10, 12, 6, 9, 11, 14, 13, 7, 4];

    return view('manager.index', compact('labels', 'data', 'data2'));
    }
    
    public function partnerIndex()
    {
        return view('partner.index');
    }
    
    public function clientIndex()
    {
        return view('client.index');
    }

    public function settings()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        return view('manager.settings', compact('parameter'));
    }

    public function settingsPost()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        $parameter->about_text = request('about_text');
         $parameter->contact_phone = request('contact_phone');
        $parameter->contact_email = request('contact_email');
        $parameter->contact_address = request('contact_address');
        $parameter->x_social = request('x_social');
        $parameter->facebook_social = request('facebook_social');
        $parameter->instagram_social = request('instagram_social');
        $parameter->linkedin_social = request('linkedin_social');
        $parameter->youtube_social = request('youtube_social');
        $parameter->tiktok_social = request('tiktok_social');
        $parameter->whatsapp_social = request('whatsapp_social');
        $parameter->save();
        return redirect()->back()->with('success', 'Settings updated successfully.');
    }

    public function about()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        return view('manager.about', compact('parameter'));
    }
    public function aboutPost()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        $parameter->about_text = request('about_text');
        $parameter->save();
        return redirect()->back()->with('success', 'About text updated successfully.');
    }
    public function terms()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        return view('manager.terms', compact('parameter'));
    }
    public function termsPost()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        $parameter->terms_text = request('terms_text');
        $parameter->save();
        return redirect()->back()->with('success', 'Terms text updated successfully.');
    }
    public function privacy()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        return view('manager.privacy', compact('parameter'));
    }
    public function privacyPost()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        $parameter->privacy_text = request('privacy_text');
        $parameter->save();
        return redirect()->back()->with('success', 'Privacy text updated successfully.');
    }
    public function images()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        return view('manager.images', compact('parameter'));
    }
    public function imagesPost()
    {
        $parameter = Parameter::query()->first();
        if (!$parameter) {
            $parameter = new Parameter();
        }
        if (request()->hasFile('logo')) {
            $logoPath = request()->file('logo')->store('settings', 's3');
            if ($parameter->logo) {
                Storage::disk('s3')->delete($parameter->logo);
            }
            $parameter->logo = $logoPath;
        }
        if (request()->hasFile('footer_logo')) {
            $footerLogoPath = request()->file('footer_logo')->store('settings', 's3');
            if ($parameter->footer_logo) {
                Storage::disk('s3')->delete($parameter->footer_logo);
            }
            $parameter->footer_logo = $footerLogoPath;
        }
        if (request()->hasFile('favicon')) {
            $faviconPath = request()->file('favicon')->store('settings', 's3');
            if ($parameter->favicon) {
                Storage::disk('s3')->delete($parameter->favicon);
            }
            $parameter->favicon = $faviconPath;
        }
        if (request()->hasFile('banner_image1')) {
            $bannerPath = request()->file('banner_image1')->store('settings', 's3');
            if ($parameter->banner_image1) {
                Storage::disk('s3')->delete($parameter->banner_image1);
            }
            $parameter->banner_image1 = $bannerPath;
        }
        if (request()->hasFile('banner_image2')) {
            $bannerPath = request()->file('banner_image2')->store('settings', 's3');
            if ($parameter->banner_image2) {
                Storage::disk('s3')->delete($parameter->banner_image2);
            }
            $parameter->banner_image2 = $bannerPath;
        }
        if (request()->hasFile('banner_image3')) {
            $bannerPath = request()->file('banner_image3')->store('settings', 's3');
            if ($parameter->banner_image3) {
                Storage::disk('s3')->delete($parameter->banner_image3);
            }
            $parameter->banner_image3 = $bannerPath;
        }
        if (request()->hasFile('pages_image')) {
            $statsPath = request()->file('pages_image')->store('settings', 's3');
            if ($parameter->pages_image) {
                Storage::disk('s3')->delete($parameter->pages_image);
            }
            $parameter->pages_image = $statsPath;
        }
        $parameter->save();
        return redirect()->back()->with('success', 'Images updated successfully.');
    }

}
