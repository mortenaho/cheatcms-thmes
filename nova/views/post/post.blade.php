@extends('home::shared.layout', [
    'title' => $title,
    'post_desc' => $post->excerpt,
    'post_keywords' => $post->keywords,
    'AjaxToken' => true,
])

@section('breadcrumb')
    <section class="nv-page-head">
        <div class="nv-container">
            <h1>{{ $post->title }}</h1>
            <nav class="nv-breadcrumb">
                <a href="/{{ $locale }}">خانه</a>
                <span>/</span>
                <a href="/{{ $locale }}/posts">نوشته‌ها</a>
            </nav>
        </div>
    </section>
@endsection

@section('body')
    <section class="nv-section">
        <div class="nv-container nv-layout-sidebar">
            <article class="nv-article" data-nv-reveal>
                @if($post->thumb)
                    <div class="nv-article__cover">
                        <img src="{{ cms_media_url($post->thumb) }}" alt="{{ $post->title }}">
                    </div>
                @endif
                <div class="nv-article__meta">
                    @if($post->author)
                        <span>✍ {{ $post->author }}</span>
                    @endif
                    @if($post->reg_date)
                        <span>📅 {{ $post->reg_date }}</span>
                    @endif
                </div>
                <div class="nv-article__content">
                    {!! $post->content !!}
                </div>
            </article>

            <aside class="nv-sidebar" data-nv-reveal>
                <h3>نوشته‌های اخیر</h3>
                <ul class="nv-sidebar__list">
                    @foreach($recent as $item)
                        <li>
                            <a href="/{{ $locale }}/post/{{ $item->id }}/{{ $item->slug ?? '' }}">{{ $item->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </section>
@endsection
