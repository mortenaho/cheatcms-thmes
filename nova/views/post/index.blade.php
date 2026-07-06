@extends('home::shared.layout', ['title' => $title, 'AjaxToken' => true])

@section('breadcrumb')
    <section class="nv-page-head">
        <div class="nv-container">
            <span class="nv-section__label">وبلاگ</span>
            <h1>{{ $title }}</h1>
        </div>
    </section>
@endsection

@section('body')
    <section class="nv-section">
        <div class="nv-container">
            <div class="nv-grid nv-grid--3">
                @forelse($posts as $post)
                    <article class="nv-card" data-nv-reveal>
                        <a href="/{{ $locale }}/post/{{ $post->id }}/{{ $post->slug ?? '' }}" class="nv-card__image">
                            @if($post->thumb)
                                <img src="{{ cms_media_url($post->thumb) }}" alt="{{ $post->title }}" loading="lazy">
                            @endif
                        </a>
                        <div class="nv-card__body">
                            @if($post->reg_date)
                                <div class="nv-card__meta"><span>{{ $post->reg_date }}</span></div>
                            @endif
                            <h3>
                                <a href="/{{ $locale }}/post/{{ $post->id }}/{{ $post->slug ?? '' }}">{{ $post->title }}</a>
                            </h3>
                            <p>{{ $post->excerpt }}</p>
                        </div>
                    </article>
                @empty
                    <p class="nv-empty">نوشته‌ای یافت نشد.</p>
                @endforelse
            </div>

            <div class="nv-pagination">
                {{ $posts->links() }}
            </div>
        </div>
    </section>
@endsection
