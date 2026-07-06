@extends('home::shared.layout', ['title' => $title, 'AjaxToken' => true, 'captcha' => true])

@section('breadcrumb')
    <section class="nv-page-head">
        <div class="nv-container">
            <span class="nv-section__label">ارتباط</span>
            <h1>{{ $title }}</h1>
        </div>
    </section>
@endsection

@section('body')
    <section class="nv-section">
        <div class="nv-container nv-contact-grid">
            <div data-nv-reveal>
                @if($contact)
                    <div class="nv-article__content" style="margin-bottom:2rem;">
                        <h2 style="margin-top:0;">{{ $contact->title }}</h2>
                        {!! $contact->content !!}
                    </div>
                @endif

                @php
                    $post_meta = $contact ? postMetaObjectToArray($contact->post_meta ?? null) : [];
                @endphp

                <div class="nv-contact-cards">
                    @if(! empty($post_meta['tel_1']))
                        <div class="nv-contact-card">
                            <div class="nv-contact-card__icon">☎</div>
                            <div>
                                <h4>تلفن</h4>
                                <a href="tel:{{ $post_meta['tel_1'] }}">{{ $post_meta['tel_1'] }}</a>
                            </div>
                        </div>
                    @endif
                    @if(! empty($post_meta['mobile']))
                        <div class="nv-contact-card">
                            <div class="nv-contact-card__icon">📱</div>
                            <div>
                                <h4>موبایل</h4>
                                <a href="tel:{{ $post_meta['mobile'] }}">{{ $post_meta['mobile'] }}</a>
                            </div>
                        </div>
                    @endif
                    @if(! empty($post_meta['email']))
                        <div class="nv-contact-card">
                            <div class="nv-contact-card__icon">✉</div>
                            <div>
                                <h4>ایمیل</h4>
                                <a href="mailto:{{ $post_meta['email'] }}">{{ $post_meta['email'] }}</a>
                            </div>
                        </div>
                    @endif
                    @if(! empty($post_meta['address']))
                        <div class="nv-contact-card">
                            <div class="nv-contact-card__icon">📍</div>
                            <div>
                                <h4>آدرس</h4>
                                <p>{{ $post_meta['address'] }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <form id="frm_contact_us" class="nv-form" data-nv-reveal>
                @csrf
                <h3>ارسال پیام</h3>
                <div class="nv-form__grid">
                    <label>
                        <span>نام و نام خانوادگی</span>
                        <input type="text" name="full_name" required>
                    </label>
                    <label>
                        <span>ایمیل</span>
                        <input type="email" name="email" required>
                    </label>
                    <label>
                        <span>موبایل</span>
                        <input type="text" name="mobile">
                    </label>
                    <label class="nv-form__full">
                        <span>پیام</span>
                        <textarea name="message" rows="5" required></textarea>
                    </label>
                </div>
                <button type="submit" class="nv-btn">ارسال پیام</button>
            </form>
        </div>
    </section>
@endsection

@push('script')
<script>
document.getElementById('frm_contact_us')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const form = e.target;
    const data = new FormData(form);
    const res = await fetch('/home/contact_us', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: data
    });
    alert(res.ok ? 'پیام شما ثبت شد.' : 'خطا در ارسال پیام.');
    if (res.ok) form.reset();
});
</script>
@endpush
