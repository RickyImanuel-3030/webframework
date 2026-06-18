<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'comments_enabled' => SiteSetting::get('comments_enabled','1'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'comments_enabled' => ['sometimes','boolean'],
        ]);

        SiteSetting::set('comments_enabled', $request->boolean('comments_enabled') ? '1':'0');

        return back()->with('status','Pengaturan disimpan.');
    }

    public function seo()
    {
        return view('admin.settings.seo', [
            'site_name' => SiteSetting::get('site_name', env('SITE_NAME')),
            'default_meta_title' => SiteSetting::get('default_meta_title', env('SITE_DEFAULT_META_TITLE')),
            'default_meta_desc' => SiteSetting::get('default_meta_desc', env('SITE_DEFAULT_META_DESC')),
            'default_og_image_path' => SiteSetting::get('default_og_image_path', env('SITE_DEFAULT_OG_IMAGE_PATH')),
            'google_analytics_id' => SiteSetting::get('google_analytics_id', env('GOOGLE_ANALYTICS_ID')),
        ]);
    }

    public function updateSeo(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required','string','max:120'],
            'default_meta_title' => ['required','string','max:190'],
            'default_meta_desc' => ['required','string','max:300'],
            'default_og_image_path' => ['nullable','string','max:500'],
            'google_analytics_id' => ['nullable','string','max:50'],
        ]);

        foreach ($data as $k=>$v) SiteSetting::set($k, $v);

        return back()->with('status','SEO global disimpan.');
    }

    public function sitemap()
    {
        return view('admin.settings.sitemap', [
            'sitemap_changefreq_default' => SiteSetting::get('sitemap_changefreq_default','daily'),
            'sitemap_priority_default' => SiteSetting::get('sitemap_priority_default','0.5'),
        ]);
    }

    public function updateSitemap(Request $request)
    {
        $data = $request->validate([
            'sitemap_changefreq_default' => ['required','in:hourly,daily,weekly,monthly'],
            'sitemap_priority_default' => ['required','regex:/^\d(\.\d)?$/'],
        ]);

        SiteSetting::set('sitemap_changefreq_default', $data['sitemap_changefreq_default']);
        SiteSetting::set('sitemap_priority_default', $data['sitemap_priority_default']);

        return back()->with('status','Pengaturan sitemap disimpan.');
    }

    public function pages()
    {
        return view('admin.settings.pages', [
            'about_title' => SiteSetting::get('about_title', 'Tentang Kami'),
            'about_content' => SiteSetting::get('about_content', SiteSetting::get('about_content_html', '')),
            'about_meta_title' => SiteSetting::get('about_meta_title', 'Tentang Kami - Fullpower News'),
            'about_meta_desc' => SiteSetting::get('about_meta_desc', 'Informasi tentang redaksi dan misi Fullpower News.'),

            'contact_title' => SiteSetting::get('contact_title', 'Kontak'),
            'contact_intro' => SiteSetting::get('contact_intro', 'Hubungi redaksi kami melalui formulir atau info kontak berikut.'),
            'contact_address' => SiteSetting::get('contact_address'),
            'contact_phone' => SiteSetting::get('contact_phone'),
            'contact_email_public' => SiteSetting::get('contact_email_public'),
            'contact_hours' => SiteSetting::get('contact_hours'),
            'contact_map_url' => SiteSetting::get('contact_map_url'),
            'contact_recipient_email' => SiteSetting::get('contact_recipient_email'),
            'contact_meta_title' => SiteSetting::get('contact_meta_title', 'Kontak - Fullpower News'),
            'contact_meta_desc' => SiteSetting::get('contact_meta_desc', 'Hubungi redaksi Fullpower News.'),
        ]);
    }

    public function updatePages(Request $request)
    {
        $data = $request->validate([
            'about_title' => ['required','string','max:120'],
            'about_content' => ['nullable','string','max:20000'],
            'about_meta_title' => ['required','string','max:190'],
            'about_meta_desc' => ['required','string','max:300'],

            'contact_title' => ['required','string','max:120'],
            'contact_intro' => ['nullable','string','max:500'],
            'contact_address' => ['nullable','string','max:1000'],
            'contact_phone' => ['nullable','string','max:120'],
            'contact_email_public' => ['nullable','email','max:190'],
            'contact_hours' => ['nullable','string','max:300'],
            'contact_map_url' => ['nullable','url','max:500'],
            'contact_recipient_email' => ['nullable','email','max:190'],
            'contact_meta_title' => ['required','string','max:190'],
            'contact_meta_desc' => ['required','string','max:300'],
        ]);

        foreach ($data as $k => $v) {
            SiteSetting::set($k, $v);
        }

        return back()->with('status','Konten halaman publik disimpan.');
    }

    public function social()
    {
        return view('admin.settings.social', [
            'social_facebook' => SiteSetting::get('social_facebook'),
            'social_x' => SiteSetting::get('social_x'),
            'social_instagram' => SiteSetting::get('social_instagram'),
            'social_youtube' => SiteSetting::get('social_youtube'),
            'social_linkedin' => SiteSetting::get('social_linkedin'),
            'social_tiktok' => SiteSetting::get('social_tiktok'),
            'social_whatsapp' => SiteSetting::get('social_whatsapp'),
        ]);
    }

    public function updateSocial(Request $request)
    {
        $data = $request->validate([
            'social_facebook' => ['nullable','url','max:500'],
            'social_x' => ['nullable','url','max:500'],
            'social_instagram' => ['nullable','url','max:500'],
            'social_youtube' => ['nullable','url','max:500'],
            'social_linkedin' => ['nullable','url','max:500'],
            'social_tiktok' => ['nullable','url','max:500'],
            'social_whatsapp' => ['nullable','url','max:500'],
        ]);

        foreach ($data as $k => $v) {
            SiteSetting::set($k, $v);
        }

        return back()->with('status', 'Pengaturan social disimpan.');
    }
}
