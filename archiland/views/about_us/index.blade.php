@extends("home::shared.layout",
["title"=>"درباره ما","AjaxToken"=>true
,"captcha"=>true
])

@section("breadcrumb")
    {{--{{$site->header_banner}}--}}
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>{{trans("home.about_us")}}</h2>
                    <ul class="crumb">
                        <li><a href="/{{app()->getLocale()}}">{{trans("home.home_page")}}</a></li>
                        <li class="sep">/</li>
                        <li>{{trans("home.about_us")}} </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- INNER PAGE BANNER END -->

@endsection

@section("body")
    <style>
        .intro{
            color:#fff;
        }
        .inner-padding p{
            color:#fefefe;
        }
    </style>
    <!-- Main -->
    @if(isset($about))

        <!-- content begin -->
        <div id="content" class="no-top no-bottom">
            <section id="section-about-us-2" class="side-bg no-padding">
                <div class="image-container col-md-5 pull-left" data-delay="0">
                    <img src="{{$about->thumb}}" alt="">
                </div>

                <div class="container">
                    <div class="row">
                        <div class="col-md-6 offset-md-6 " data-animation="fadeInRight" data-delay="200">
                            <div class="inner-padding about-content" style="direction: {{$dir}}">
                                <h3>{{$about->title}}</h3>
                                <p class="intro">{{$about->excerpt}}</p>
                                {!! $about->content !!}
                            </div>

                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </section>


            <!-- section begin -->
            <section id="view-all-projects" class="call-to-action bg-color dark text-center" data-speed="5"
                     data-type="background" aria-label="view-all-projects">
                <a href="/{{$locale}}/contact-us" class="btn btn-line black btn-big"> {{trans("home.contact_us")}} </a>
            </section>
            <!-- logo carousel section close -->
        </div>
    @endif

@endsection

@push("script")
@endpush
