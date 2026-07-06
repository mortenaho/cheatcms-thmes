<?php

namespace App\Themes\nova\Database\Seeders;

use App\Support\ThemePath;
use App\Themes\nova\Database\Seeders\Data\DemoContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensureDemoImages();

        $this->purgeDemoContent();

        $now = now();

        foreach (DemoContent::sliders() as $slider) {
            DB::table('slider')->insert(array_merge($slider, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $this->insertPost(DemoContent::aboutUs(), $now);
        $contactId = $this->insertPost(DemoContent::contactInfo(), $now);

        foreach (DemoContent::contactMeta() as $meta) {
            DB::table('post_meta')->insert([
                'post_id' => $contactId,
                'meta_key' => $meta['meta_key'],
                'meta_value' => $meta['meta_value'],
            ]);
        }

        foreach (DemoContent::services() as $service) {
            $this->insertPost($service, $now);
        }

        foreach (DemoContent::posts() as $post) {
            $this->insertPost($post, $now);
        }

        DB::table('setting')
            ->where('language', 'fa')
            ->update(DemoContent::settingFa());

        foreach (DemoContent::menuLinksFa() as $from => $to) {
            DB::table('menu')
                ->where('language', 'fa')
                ->where('link_address', $from)
                ->update(['link_address' => $to, 'updated_at' => $now]);

            DB::table('menu_temp')
                ->where('language', 'fa')
                ->where('link_address', $from)
                ->update(['link_address' => $to, 'updated_at' => $now]);
        }

        cache()->forget('all_fa');
        cache()->forget('all');
        cache()->forget('contact_info_fa');
    }

    private function purgeDemoContent(): void
    {
        $demoPostIds = DB::table('post')
            ->where('uid', 'like', DemoContent::UID_PREFIX.'%')
            ->pluck('id');

        if ($demoPostIds->isNotEmpty()) {
            DB::table('post_meta')->whereIn('post_id', $demoPostIds)->delete();
            DB::table('post')->whereIn('id', $demoPostIds)->delete();
        }

        DB::table('slider')->where('language', 'fa')->delete();
    }

    private function insertPost(array $data, $now): int
    {
        return DB::table('post')->insertGetId(array_merge($data, [
            'user_id' => 1,
            'category_id' => null,
            'parent' => null,
            'has_comment' => 0,
            'comment_count' => 0,
            'is_login' => null,
            'link_address' => null,
            'visit' => 0,
            'featured' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]));
    }

    private function ensureDemoImages(): void
    {
        $demoDir = ThemePath::themePublicRoot('nova').DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'demo';

        if (! is_dir($demoDir)) {
            File::makeDirectory($demoDir, 0755, true);
        }

        $names = array_merge(
            ['slider-1', 'slider-2', 'slider-3', 'about'],
            array_map(fn ($n) => 'service-'.$n, range(1, 6)),
            array_map(fn ($n) => 'post-'.$n, range(1, 6)),
        );

        $colors = ['#1d4ed8', '#7c3aed', '#0d9488', '#f59e0b', '#6366f1', '#ec4899', '#14b8a6', '#f97316'];

        foreach ($names as $index => $name) {
            $target = $demoDir.DIRECTORY_SEPARATOR.$name.'.svg';

            if (is_file($target)) {
                continue;
            }

            $color = $colors[$index % count($colors)];
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="800" viewBox="0 0 1200 800">
<defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="{$color}"/><stop offset="100%" stop-color="#0f172a"/></linearGradient></defs>
<rect width="1200" height="800" fill="url(#g)"/>
<text x="600" y="420" text-anchor="middle" fill="white" font-family="Tahoma,sans-serif" font-size="48" font-weight="700">Nova</text>
</svg>
SVG;

            File::put($target, $svg);
        }
    }
}
