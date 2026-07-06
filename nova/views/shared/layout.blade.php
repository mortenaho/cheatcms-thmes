<?php

$site = $site ?? (object) [
    'keywords' => '',
    'description' => '',
    'title' => config('app.name'),
    'header_logo' => '',
    'footer_logo' => '',
    'site_name' => config('app.name'),
    'favicon' => '',
];
$locale = $locale ?? app()->getLocale();
$dir = $dir ?? (config("app.siteLang.{$locale}.dir") === 'rtl' ? 'rtl' : 'ltr');

$post_meta = ($contact_info ?? null)
    ? postMetaObjectToArray($contact_info->post_meta ?? null)
    : [];
$tel_1 = $post_meta['tel_1'] ?? '';
$tel_2 = $post_meta['tel_2'] ?? '';
$mobile = $post_meta['mobile'] ?? '';
$email = $post_meta['email'] ?? '';
$address = $post_meta['address'] ?? '';
?>
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add('js');</script>
    <meta name="description" content="{{ $post_desc ?? $site->description }}">
    <meta name="keywords" content="{{ $post_keywords ?? $site->keywords }}">
    <title>{{ $title ?? $site->title }} | {{ $site->title }}</title>

    @isset($AjaxToken)
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endisset

    @if(! empty($site->favicon))
        <link rel="icon" href="{{ $site->favicon }}">
    @endif

    <link rel="stylesheet" href="{{ themeSharedAssets('css/farsi_font/farsi-font.css') }}">
    <link rel="stylesheet" href="{{ themeAssets('css/style.css') }}?v=2.0.3">
    @stack('styles')
</head>
<body class="nova-body" data-dir="{{ $dir }}">

@if($tel_1 || $email)
    <div class="nv-topbar">
        <div class="nv-container nv-topbar__inner">
            <div class="nv-topbar__contacts">
                @if($tel_1)
                    <a href="tel:{{ $tel_1 }}">☎ {{ $tel_1 }}</a>
                @endif
                @if($mobile)
                    <a href="tel:{{ $mobile }}">📱 {{ $mobile }}</a>
                @endif
                @if($email)
                    <a href="mailto:{{ $email }}">✉ {{ $email }}</a>
                @endif
            </div>
            <span>{{ strip_tags($site->description ?? '') }}</span>
        </div>
    </div>
@endif

<header class="nv-header" data-nv-header>
    <div class="nv-container nv-header__inner">
        <a href="/{{ $locale }}" class="nv-logo">
            @if(! empty($site->header_logo))
                <img src="{{ cms_media_url($site->header_logo) }}" alt="{{ $site->site_name }}">
            @else
                <span class="nv-logo__text">{{ $site->site_name ?? $site->title }}</span>
            @endif
        </a>

        <button type="button" class="nv-nav-toggle" aria-label="منو" data-nv-nav-toggle>
            <span></span><span></span><span></span>
        </button>

        <nav class="nv-nav" data-nv-nav>
            <div class="nv-nav__panel">
                @include('home::shared.nav_menu', ['menus' => $menu ?? collect()])
            </div>
        </nav>

        <div class="nv-header__actions">
            <a href="/{{ $locale }}/contact-us" class="nv-btn nv-btn--sm nv-header__cta">تماس با ما</a>
        </div>
    </div>
</header>

@hasSection('hero')
    @yield('hero')
@endif

@hasSection('breadcrumb')
    @yield('breadcrumb')
@endif

<main class="nv-main">
    @yield('body')
</main>

<footer class="nv-footer">
    <div class="nv-footer__mesh"></div>
    <div class="nv-container nv-footer__grid">
        <div class="nv-footer__brand">
            @if(! empty($site->footer_logo))
                <img src="{{ cms_media_url($site->footer_logo) }}" alt="{{ $site->site_name }}">
            @endif
            <h3 class="nv-footer__title">{{ $site->site_name ?? $site->title }}</h3>
            <p class="nv-footer__text">{{ $site->description }}</p>
        </div>
        <div>
            <h4 class="nv-footer__label">تماس</h4>
            @if($tel_1)
                <p><a href="tel:{{ $tel_1 }}">{{ $tel_1 }}</a></p>
            @endif
            @if($tel_2)
                <p><a href="tel:{{ $tel_2 }}">{{ $tel_2 }}</a></p>
            @endif
            @if($email)
                <p><a href="mailto:{{ $email }}">{{ $email }}</a></p>
            @endif
            @if($address)
                <p>{{ $address }}</p>
            @endif
        </div>
        <div>
            <h4 class="nv-footer__label">دسترسی سریع</h4>
            <ul class="nv-footer__links">
                <li><a href="/{{ $locale }}">صفحه اصلی</a></li>
                <li><a href="/{{ $locale }}/posts">نوشته‌ها</a></li>
                <li><a href="/{{ $locale }}/about-us">درباره ما</a></li>
                <li><a href="/{{ $locale }}/contact-us">تماس با ما</a></li>
            </ul>
        </div>
        <div>
            <h4 class="nv-footer__label">CheataCMS</h4>
            <p class="nv-footer__text">پلتفرم مدیریت محتوای مدرن با پشتیبانی چند قالب و چند زبان.</p>
        </div>
    </div>
    <div class="nv-footer__bottom">
        <div class="nv-container">
            <span>© {{ date('Y') }} {{ $site->site_name ?? $site->title }}</span>
            <span class="nv-badge">Nova Theme v2</span>
        </div>
    </div>
</footer>

<script src="{{ themeAssets('js/main.js') }}?v=2.0.3" defer></script>
@stack('script')
</body>
</html>
