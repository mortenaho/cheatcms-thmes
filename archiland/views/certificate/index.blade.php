@extends("home::shared.layout",
["title"=>trans("home.certificate"),
"AjaxToken"=>true
,"captcha"=>true
])

@section("breadcrumb")
    {{--{{$site->header_banner}}--}}
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12 pt-4">
                    <h1>{{trans("home.certificate")}}</h1>
                    <ul class="crumb">
                        <li><a href="/{{app()->getLocale()}}">{{trans("home.home_page")}}</a></li>
                        <li class="sep">/</li>
                        <li> {{trans("home.certificate")}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- INNER PAGE BANNER END -->

@endsection


@section("body")
    <div id="content">
        <div class="container">
            <div class="row" style="direction: {{$dir}}">
                @foreach($certificate as $item)
                    <div class="col-md-4 wow fadeInLeft animated pb-4 certificate-item">
                        <h3><span class="id-color">  {{$item->title}}</span></h3>
                        <p style="height: 24px;margin-bottom: -20px">{{$item->excerpt}}</p>
                        <div class="spacer-single" style="background-size: cover;"></div>
                        <a class="image-popup-no-margins" href="{{$item->thumb}}">
                            <img src="{{$item->thumb}}"  class="img-responsive img-certificate" alt=" {{$item->title}}">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection



@push("script")

@endpush
