<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::set('comments_enabled','1');

        // SEO global defaults (can be overridden via CMS)
        SiteSetting::set('site_name', env('SITE_NAME', 'Fullpower News'));
        SiteSetting::set('default_meta_title', env('SITE_DEFAULT_META_TITLE', 'Fullpower News – Portal Berita Profesional'));
        SiteSetting::set('default_meta_desc', env('SITE_DEFAULT_META_DESC', 'Berita terbaru, populer, dan trending. SEO-ready & performa tinggi.'));
        SiteSetting::set('default_og_image_path', env('SITE_DEFAULT_OG_IMAGE_PATH', null));

        // Social links
        SiteSetting::set('social_facebook', null);
        SiteSetting::set('social_x', null);
        SiteSetting::set('social_instagram', null);
        SiteSetting::set('social_youtube', null);
        SiteSetting::set('social_linkedin', null);
        SiteSetting::set('social_tiktok', null);
        SiteSetting::set('social_whatsapp', null);

        // Sitemap defaults
        SiteSetting::set('sitemap_changefreq_default','daily');
        SiteSetting::set('sitemap_priority_default','0.5');

        // Public pages content
        SiteSetting::set('about_title', 'Tentang Kami');
        SiteSetting::set('about_content', 'Fullpower News adalah portal berita digital yang berfokus pada kecepatan, akurasi, dan kualitas editorial.');
        SiteSetting::set('about_meta_title', 'Tentang Kami - Fullpower News');
        SiteSetting::set('about_meta_desc', 'Informasi tentang redaksi dan misi Fullpower News.');

        SiteSetting::set('contact_title', 'Kontak');
        SiteSetting::set('contact_intro', 'Hubungi redaksi kami melalui formulir atau info kontak berikut.');
        SiteSetting::set('contact_address', null);
        SiteSetting::set('contact_phone', null);
        SiteSetting::set('contact_email_public', null);
        SiteSetting::set('contact_hours', null);
        SiteSetting::set('contact_map_url', null);
        SiteSetting::set('contact_recipient_email', null);
        SiteSetting::set('contact_meta_title', 'Kontak - Fullpower News');
        SiteSetting::set('contact_meta_desc', 'Hubungi redaksi Fullpower News.');
    }
}
