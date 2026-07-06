@extends('home::shared.layout', ['title' => '404'])

@section('breadcrumb')
    <section class="nv-page-head">
        <div class="nv-container">
            <h1>صفحه یافت نشد</h1>
        </div>
    </section>
@endsection

@section('body')
    <section class="nv-section">
        <div class="nv-container nv-empty-state" data-nv-reveal>
            <div class="nv-empty-state__code">۴۰۴</div>
            <h2>صفحه مورد نظر یافت نشد</h2>
            <p>{{ $message ?? 'صفحه‌ای که دنبال آن هستید وجود ندارد یا حذف شده است.' }}</p>
            <a href="/{{ $locale ?? app()->getLocale() }}" class="nv-btn" style="margin-top:1.5rem;">بازگشت به صفحه اصلی</a>
        </div>
    </section>
@endsection
