<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function about()
    {
        $title = SiteSetting::get('about_title', 'Tentang Kami');
        $aboutContent = SiteSetting::get('about_content', SiteSetting::get('about_content_html', ''));
        $metaTitle = SiteSetting::get('about_meta_title', $title.' - Fullpower News');
        $metaDescription = SiteSetting::get('about_meta_desc', 'Informasi tentang redaksi dan misi Fullpower News.');

        return view('public.about', compact('title', 'aboutContent', 'metaTitle', 'metaDescription'));
    }

    public function contact()
    {
        $title = SiteSetting::get('contact_title', 'Kontak');
        $intro = SiteSetting::get('contact_intro', 'Hubungi redaksi kami melalui formulir atau info kontak berikut.');
        $address = SiteSetting::get('contact_address');
        $phone = SiteSetting::get('contact_phone');
        $emailPublic = SiteSetting::get('contact_email_public');
        $hours = SiteSetting::get('contact_hours');
        $mapUrl = SiteSetting::get('contact_map_url');
        $metaTitle = SiteSetting::get('contact_meta_title', 'Kontak - Fullpower News');
        $metaDescription = SiteSetting::get('contact_meta_desc', 'Hubungi redaksi Fullpower News.');

        return view('public.contact', compact(
            'title',
            'intro',
            'address',
            'phone',
            'emailPublic',
            'hours',
            'mapUrl',
            'metaTitle',
            'metaDescription'
        ));
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['required','email','max:190'],
            'message' => ['required','string','max:2000'],
        ]);

        $to = SiteSetting::get('contact_recipient_email') ?: config('mail.from.address');

        Mail::raw("From: {$data['name']} <{$data['email']}>\n\n{$data['message']}", function ($m) use ($to) {
            $m->to($to)->subject('[Kontak] Portal Berita Fullpower');
        });

        return back()->with('status', 'Pesan terkirim.');
    }
}
