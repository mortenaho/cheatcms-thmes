@php
    if(!isset($lang)){$lang="fa";}
@endphp

@extends("home::shared.layout",
["title"=>"صفحه اصلی","has_slider"=>"true","sliders"=>$sliders,"AjaxToken"=>true
,"captcha"=>true,"lang"=>$lang
])


@section("body")
    <!-- Main -->


    <!-- works -->


    {{--    @include("home::index._testimonial")--}}

    @if(isset($about))
        <!-- section begin -->
        <section id="section-steps" class="text-light">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-md-3 text-center wow fadeInUp">
                        <h1>{{$about->title}}</h1>
                        <div class="separator"><span><i class="fa fa-circle"></i></span></div>
                        <div class="spacer-single"></div>
                    </div>

                    <div class="col-md-12">
                        <div class="main-about-content">
                            {{--                       {{ $about->excerpt }}--}}
                            {!! $about->content !!}
                            <div class="text-center" data-speed="5"  >
                                <a href="/{{$locale}}/about-us" class="btn btn-line  btn-big"> {{trans("home.more")}} </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- section close -->
    @endif

    <!-- section begin -->
    @if(plugin::is_active("portfolio"))
        @include("home::index._portfolio")
    @endif
    <!-- section close -->

    <!-- section services begin -->
    @if(plugin::is_active("service"))
        @include("home::index._service")
    @endif
    <!-- section services close -->

    <!-- section begin -->
    @if(plugin::is_active("product"))
        @include("home::index._product")
    @endif
    <!-- section close -->

    <!-- section begin -->
    <section id="view-all-projects" class="call-to-action bg-color text-center" data-speed="5" data-type="background"
             aria-label="view-all-projects">
        <a href="/{{$locale}}/products" class="btn btn-line black btn-big"> {{trans("home.show_all")}} </a>
    </section>
    <!-- section close -->

    <!-- section begin -->
    @if(plugin::is_active("customer"))
        <!-- start customer -->
        @include("home::index._customer")
        <!-- end customer -->
    @endif
    <!-- section close -->

    <!-- section begin -->
    @if(plugin::is_active("agency"))
        <!-- start customer -->
        @include("home::index._agency")
        <!-- end customer -->
    @endif
    <!-- section close -->

    <!-- start last articles -->
        @include("home::index._last_post",["last_post"=>$last_post])
    <!-- end last articles -->

    @if(plugin::is_active("certificate"))
        <!-- start certificate -->
        @include("home::index._certificate")
        <!-- end customer -->
    @endif

{{--    @include("home::shared._newslatter")--}}

@endsection
@push("script")
{{--    <script src="{{themeAssets("assets/plugin/validation/validate.min.js")}}"></script>--}}
<script>

$( document ).ready(function() {
    lazyLoadImages( $('.lazyload') );
});

var setImageSrcFromDataAttribute = function( imageElement ) {
    let imageUrl = imageElement.data( 'src' );
    imageElement.attr('src', imageUrl);
}

var lazyLoadImages = function( imageElements ) {
    imageElements.each( function() {
    setImageSrcFromDataAttribute( $( this ) );
    });
}
</script>
    <script src="{{themeAssets("assets/script/contact_us.js")}}"></script>
@endpush
