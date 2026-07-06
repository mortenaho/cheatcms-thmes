@extends('home::shared.layout', [
    'title' => $title,
    'AjaxToken' => true,
])

@section('hero')
    <section class="nv-hero">
        <div class="nv-hero__glow nv-hero__glow--1"></div>
        <div class="nv-hero__glow nv-hero__glow--2"></div>

        @if($sliders->isNotEmpty())
            <div class="nv-hero__slider" data-nv-slider>
                @foreach($sliders as $slider)
                    <article class="nv-hero__slide {{ $loop->first ? 'is-active' : '' }}"
                             @if($slider->photo) style="background-image:url('{{ e(cms_media_url($slider->photo)) }}')" @endif>
                        <div class="nv-container nv-hero__content">
                            <span class="nv-hero__eyebrow">{{ $slider->sub_title ?: $site->title }}</span>
                            <h1>{{ $slider->title }}</h1>
                            @if($slider->description)
                                <p>{{ $slider->description }}</p>
                            @endif
                            <div class="nv-hero__actions">
                                @if($slider->link)
                                    <a href="{{ $slider->link }}" class="nv-btn nv-btn--accent">بیشتر بدانید</a>
                                @endif
                                <a href="/{{ $locale }}/contact-us" class="nv-btn nv-btn--ghost" style="color:#fff;border-color:rgba(255,255,255,.3);">تماس با ما</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($sliders->count() > 1)
                <div class="nv-hero__controls">
                    <div class="nv-container nv-hero__controls-inner">
                        <div class="nv-hero__arrows">
                            <button type="button" class="nv-hero__arrow" data-nv-slider-prev aria-label="قبلی">›</button>
                            <button type="button" class="nv-hero__arrow" data-nv-slider-next aria-label="بعدی">‹</button>
                        </div>
                        <div class="nv-hero__dots" data-nv-slider-dots>
                            @foreach($sliders as $slider)
                                <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" aria-label="اسلاید {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="nv-hero__progress">
                    <div class="nv-hero__progress-bar" data-nv-slider-progress></div>
                </div>
            @endif
        @else
            <div class="nv-hero__slider">
                <article class="nv-hero__slide is-active">
                    <div class="nv-container nv-hero__content">
                        <span class="nv-hero__eyebrow">خوش آمدید</span>
                        <h1>{{ $site->title }}</h1>
                        <p>{{ $site->description }}</p>
                        <div class="nv-hero__actions">
                            <a href="/{{ $locale }}/contact-us" class="nv-btn nv-btn--accent">شروع همکاری</a>
                            <a href="/{{ $locale }}/about-us" class="nv-btn nv-btn--light">درباره ما</a>
                        </div>
                    </div>
                </article>
            </div>
        @endif
    </section>
@endsection

@section('body')
    <section class="nv-section nv-section--surface">
        <div class="nv-container">
            <div class="nv-stats" data-nv-reveal>
                <div class="nv-stat">
                    <span class="nv-stat__value" data-nv-count="150" data-nv-suffix="+">0+</span>
                    <span class="nv-stat__label">پروژه موفق</span>
                </div>
                <div class="nv-stat">
                    <span class="nv-stat__value" data-nv-count="12" data-nv-suffix="">0</span>
                    <span class="nv-stat__label">سال تجربه</span>
                </div>
                <div class="nv-stat">
                    <span class="nv-stat__value" data-nv-count="98" data-nv-suffix="%">0%</span>
                    <span class="nv-stat__label">رضایت مشتری</span>
                </div>
                <div class="nv-stat">
                    <span class="nv-stat__value" data-nv-count="24" data-nv-suffix="/7">0/7</span>
                    <span class="nv-stat__label">پشتیبانی</span>
                </div>
            </div>
        </div>
    </section>

    @if($about)
        <section class="nv-section">
            <div class="nv-container nv-about" data-nv-reveal>
                <div class="nv-about__media">
                    @if($about->thumb)
                        <img src="{{ cms_media_url($about->thumb) }}" alt="{{ $about->title }}">
                    @endif
                    <div class="nv-about__badge">
                        <strong>+۱۰</strong>
                        <span>سال نوآوری در وب</span>
                    </div>
                </div>
                <div class="nv-about__content">
                    <span class="nv-section__label">درباره ما</span>
                    <h2 class="nv-section__title">{{ $about->title }}</h2>
                    <p>{{ $about->excerpt }}</p>
                    <ul class="nv-checklist">
                        <li>طراحی واکنش‌گرا و مدرن</li>
                        <li>پنل مدیریت قدرتمند</li>
                        <li>پشتیبانی چند زبانه</li>
                    </ul>
                    <a href="/{{ $locale }}/about-us" class="nv-btn">بیشتر بخوانید</a>
                </div>
            </div>
        </section>
    @endif

    @if($services->isNotEmpty())
        <section class="nv-section nv-section--surface">
            <div class="nv-container">
                <div class="nv-section__head" data-nv-reveal>
                    <div>
                        <span class="nv-section__label">خدمات</span>
                        <h2 class="nv-section__title">راهکارهای ما</h2>
                        <p class="nv-section__subtitle">آنچه برای رشد کسب‌وکار شما ارائه می‌دهیم</p>
                    </div>
                </div>
                <div class="nv-bento">
                    @foreach($services as $service)
                        <article class="nv-bento__item {{ $loop->first ? 'nv-bento__item--featured' : '' }}" data-nv-reveal>
                            @if($service->thumb)
                                <div class="nv-bento__image">
                                    <img src="{{ cms_media_url($service->thumb) }}" alt="{{ $service->title }}" loading="lazy">
                                </div>
                            @endif
                            <div class="nv-bento__body">
                                <span class="nv-bento__index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3>{{ $service->title }}</h3>
                                <p>{{ $service->excerpt }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($lastPosts->isNotEmpty())
        <section class="nv-section">
            <div class="nv-container">
                <div class="nv-section__head" data-nv-reveal>
                    <div>
                        <span class="nv-section__label">وبلاگ</span>
                        <h2 class="nv-section__title">آخرین نوشته‌ها</h2>
                    </div>
                    <a href="/{{ $locale }}/posts" class="nv-link">مشاهده همه</a>
                </div>
                <div class="nv-grid nv-grid--3">
                    @foreach($lastPosts as $post)
                        <article class="nv-card" data-nv-reveal>
                            <a href="/{{ $locale }}/post/{{ $post->id }}/{{ $post->slug ?? '' }}" class="nv-card__image">
                                @if($post->thumb)
                                    <img src="{{ cms_media_url($post->thumb) }}" alt="{{ $post->title }}" loading="lazy">
                                @endif
                            </a>
                            <div class="nv-card__body">
                                @if($post->reg_date)
                                    <div class="nv-card__meta">
                                        <span>{{ $post->reg_date }}</span>
                                    </div>
                                @endif
                                <h3>
                                    <a href="/{{ $locale }}/post/{{ $post->id }}/{{ $post->slug ?? '' }}">{{ $post->title }}</a>
                                </h3>
                                <p>{{ $post->excerpt }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="nv-section">
        <div class="nv-container" data-nv-reveal>
            <div class="nv-cta">
                <div class="nv-cta__inner">
                    <h2>آماده شروع پروژه بعدی هستید؟</h2>
                    <p>با تیم ما تماس بگیرید تا بهترین راهکار را برای کسب‌وکار شما طراحی کنیم.</p>
                    <a href="/{{ $locale }}/contact-us" class="nv-btn nv-btn--light">درخواست مشاوره رایگان</a>
                </div>
            </div>
        </div>
    </section>
@endsection
