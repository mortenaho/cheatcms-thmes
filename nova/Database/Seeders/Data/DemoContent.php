<?php

namespace App\Themes\nova\Database\Seeders\Data;

final class DemoContent
{
    public const UID_PREFIX = 'nova-demo-';

    public static function image(string $name): string
    {
        $base = pathinfo($name, PATHINFO_FILENAME);

        return '/Themes/nova/images/demo/'.$base.'.svg';
    }

    /** @return list<array<string, mixed>> */
    public static function sliders(): array
    {
        return [
            [
                'title' => 'راهکاری مدرن برای وب‌سایت‌های حرفه‌ای',
                'sub_title' => 'قالب Nova',
                'description' => 'طراحی تمیز، سریع و کاملاً واکنش‌گرا برای کسب‌وکارهای نوآور.',
                'link' => '/fa/contact-us',
                'photo' => self::image('slider-1.jpg'),
                'language' => 'fa',
                'ordering' => 1,
                'status' => 1,
            ],
            [
                'title' => 'مدیریت محتوا بدون دردسر',
                'sub_title' => 'CheataCMS',
                'description' => 'انتشار نوشته، خدمات و صفحات با پنل مدیریت قدرتمند.',
                'link' => '/fa/posts',
                'photo' => self::image('slider-2.jpg'),
                'language' => 'fa',
                'ordering' => 2,
                'status' => 1,
            ],
            [
                'title' => 'آماده برای رشد کسب‌وکار شما',
                'sub_title' => 'مقیاس‌پذیر',
                'description' => 'از استارتاپ تا سازمان بزرگ — زیرساختی امن و انعطاف‌پذیر.',
                'link' => '/fa/about-us',
                'photo' => self::image('slider-3.jpg'),
                'language' => 'fa',
                'ordering' => 3,
                'status' => 1,
            ],
        ];
    }

    public static function aboutUs(): array
    {
        return [
            'uid' => self::UID_PREFIX.'about',
            'title' => 'درباره CheataCMS',
            'slug' => 'about-us',
            'excerpt' => 'ما پلتفرمی می‌سازیم که تیم‌ها بتوانند محتوای خود را سریع، زیبا و حرفه‌ای منتشر کنند.',
            'content' => '<p>CheataCMS یک سیستم مدیریت محتوای مدرن است که با Laravel ساخته شده و از چند قالب، چند زبان و ماژول‌های متنوع پشتیبانی می‌کند.</p><p>قالب <strong>Nova</strong> برای نمایش بهتر کسب‌وکارهای دیجیتال طراحی شده است.</p>',
            'thumb' => self::image('about.jpg'),
            'keywords' => 'cms,nova,cheatacms',
            'author' => 'تیم CheataCMS',
            'post_type' => 'about_us',
            'language' => 'fa',
            'status' => 1,
            'ordering' => 1,
        ];
    }

    public static function contactInfo(): array
    {
        return [
            'uid' => self::UID_PREFIX.'contact',
            'title' => 'اطلاعات تماس',
            'slug' => 'contact-info',
            'excerpt' => 'با ما در ارتباط باشید.',
            'content' => '<p>برای مشاوره، پشتیبانی یا همکاری با ما تماس بگیرید.</p>',
            'keywords' => 'تماس,پشتیبانی',
            'author' => 'CheataCMS',
            'post_type' => 'contact_info',
            'language' => 'fa',
            'status' => 1,
            'ordering' => 1,
        ];
    }

    /** @return list<array{meta_key: string, meta_value: string}> */
    public static function contactMeta(): array
    {
        return [
            ['meta_key' => 'tel_1', 'meta_value' => '021-12345678'],
            ['meta_key' => 'tel_2', 'meta_value' => '021-87654321'],
            ['meta_key' => 'mobile', 'meta_value' => '09121234567'],
            ['meta_key' => 'fax', 'meta_value' => '021-11223344'],
            ['meta_key' => 'email', 'meta_value' => 'info@cheatacms.local'],
            ['meta_key' => 'address', 'meta_value' => 'تهران، خیابان ولیعصر، پلاک ۱۲۳۴'],
            ['meta_key' => 'latitude', 'meta_value' => '35.7219'],
            ['meta_key' => 'longitude', 'meta_value' => '51.3347'],
        ];
    }

    /** @return list<array<string, mixed>> */
    public static function services(): array
    {
        $items = [
            ['title' => 'طراحی رابط کاربری', 'excerpt' => 'طراحی UI/UX مدرن متناسب با برند شما.'],
            ['title' => 'توسعه وب', 'excerpt' => 'پیاده‌سازی سایت و پنل با Laravel و تکنولوژی‌های روز.'],
            ['title' => 'سئو و بهینه‌سازی', 'excerpt' => 'بهبود رتبه گوگل و افزایش ترافیک ارگانیک.'],
            ['title' => 'پشتیبانی فنی', 'excerpt' => 'نگهداری، به‌روزرسانی و مانیتورینگ ۲۴ ساعته.'],
            ['title' => 'فروشگاه آنلاین', 'excerpt' => 'راه‌اندازی فروشگاه با درگاه پرداخت و مدیریت سفارش.'],
            ['title' => 'مشاوره دیجیتال', 'excerpt' => 'استراتژی محتوا و تحول دیجیتال کسب‌وکار.'],
        ];

        return collect($items)->map(function (array $item, int $index) {
            $n = $index + 1;

            return [
                'uid' => self::UID_PREFIX.'service-'.$n,
                'title' => $item['title'],
                'slug' => 'service-'.$n,
                'excerpt' => $item['excerpt'],
                'content' => '<p>'.$item['excerpt'].'</p>',
                'thumb' => self::image('service-'.$n.'.jpg'),
                'keywords' => 'خدمات,nova',
                'author' => 'CheataCMS',
                'post_type' => 'service',
                'language' => 'fa',
                'status' => 1,
                'ordering' => $n,
            ];
        })->all();
    }

    /** @return list<array<string, mixed>> */
    public static function posts(): array
    {
        $items = [
            ['title' => 'ترندهای طراحی وب در ۲۰۲۶', 'excerpt' => 'نگاهی به مینیمالیسم و تایپوگرافی جسورانه.'],
            ['title' => 'چرا Laravel برای CMS مناسب است؟', 'excerpt' => 'مزایای امنیت و توسعه‌پذیری Laravel.'],
            ['title' => 'راهنمای سئو برای کسب‌وکارهای محلی', 'excerpt' => '۵ اقدام ساده برای دیده شدن در جستجو.'],
            ['title' => 'بهینه‌سازی سرعت سایت', 'excerpt' => 'کش، فشرده‌سازی و lazy-load تصاویر.'],
            ['title' => 'تجربه کاربری در پنل مدیریت', 'excerpt' => 'ساده‌سازی پنل برای تیم محتوا.'],
            ['title' => 'چندزبانه کردن وب‌سایت', 'excerpt' => 'پیاده‌سازی fa/en/ar با قالب Nova.'],
        ];

        return collect($items)->map(function (array $item, int $index) {
            $n = $index + 1;

            return [
                'uid' => self::UID_PREFIX.'post-'.$n,
                'title' => $item['title'],
                'slug' => 'post-'.$n,
                'excerpt' => $item['excerpt'],
                'content' => '<p>'.$item['excerpt'].'</p><p>این یک نوشته نمونه برای نمایش قالب Nova است.</p>',
                'thumb' => self::image('post-'.$n.'.jpg'),
                'keywords' => 'وبلاگ,nova,demo',
                'author' => 'مدیر سایت',
                'post_type' => 'post',
                'language' => 'fa',
                'status' => 1,
                'ordering' => $n,
                'reg_date' => now()->subDays(6 - $index)->format('Y-m-d'),
            ];
        })->all();
    }

    public static function settingFa(): array
    {
        return [
            'title' => 'CheataCMS | Nova',
            'site_name' => 'CheataCMS',
            'about' => 'پلتفرم مدیریت محتوای مدرن با قالب Nova',
            'description' => 'نمایش حرفه‌ای کسب‌وکار شما با CMS قدرتمند و قالب Nova',
            'keywords' => 'cms,nova,مدیریت محتوا,طراحی وب',
            'contact_info' => 'info@cheatacms.local',
            'email' => 'info@cheatacms.local',
            'header_color' => '#5345f8',
            'footer_color' => '#11131a',
        ];
    }

    /** @return array<string, string> */
    public static function menuLinksFa(): array
    {
        return [
            '/' => '/fa',
            '/contact-us' => '/fa/contact-us',
            '/services' => '/fa/posts',
            '/posts' => '/fa/posts',
            '/about-us' => '/fa/about-us',
        ];
    }
}
