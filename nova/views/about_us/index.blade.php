@extends('home::shared.layout', ['title' => $title, 'AjaxToken' => true])

@section('breadcrumb')
    <section class="nv-page-head">
        <div class="nv-container">
            <span class="nv-section__label">تیم ما</span>
            <h1>{{ $title }}</h1>
        </div>
    </section>
@endsection

@section('body')
    <section class="nv-section">
        <div class="nv-container">
            @if($about)
                <div class="nv-about" data-nv-reveal>
                    @if($about->thumb)
                        <div class="nv-about__media">
                            <img src="{{ cms_media_url($about->thumb) }}" alt="{{ $about->title }}">
                        </div>
                    @endif
                    <div class="nv-article nv-about__content">
                        <h2 class="nv-section__title">{{ $about->title }}</h2>
                        <div class="nv-article__content">
                            {!! $about->content !!}
                        </div>
                    </div>
                </div>
            @else
                <p class="nv-empty-state">محتوای درباره ما هنوز ثبت نشده است.</p>
            @endif
        </div>
    </section>
@endsection
