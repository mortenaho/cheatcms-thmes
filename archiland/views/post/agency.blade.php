@extends("home::shared.layout",
["title"=>$post->title,
"AjaxToken"=>"true",
"captcha"=>true,

])

<?php
$post_meta = collect($post->post_meta);

$manager = "";
$phone = "";
$website = "";
$mobile = "";
$latitude = "";
$longitude = "";
$address = "";
$email="";
$instagram="";

if ($post_meta->firstWhere("meta_key", "manager") != null) {
    $manager = $post_meta->firstWhere("meta_key", "manager")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "phone") != null) {
    $phone = $post_meta->firstWhere("meta_key", "phone")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "website") != null) {
    $website = $post_meta->firstWhere("meta_key", "website")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "mobile") != null) {
    $mobile = $post_meta->firstWhere("meta_key", "mobile")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "latitude") != null) {
    $latitude = $post_meta->firstWhere("meta_key", "latitude")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "longitude") != null) {
    $longitude = $post_meta->firstWhere("meta_key", "longitude")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "address") != null) {
    $address = $post_meta->firstWhere("meta_key", "address")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "email") != null) {
    $email = $post_meta->firstWhere("meta_key", "email")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "instagram") != null) {
    $instagram = $post_meta->firstWhere("meta_key", "instagram")->meta_value;
}

?>


@section("breadcrumb")
    {{--    {{$site->header_banner}}--}}
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{$post->title}}</h1>
                    <ul class="crumb">
                        <li><a href="/{{$locale}}/">خانه</a></li>
                        <li><a href="/{{$locale}}/products">نمایندگی</a></li>
                        @isset($post->category)
                            <li>
                                <a href="/{{$locale}}/category/{{$post->category->id}}/{{$post->category->url_slug}}">
                                    {{$post->category->title}}
                                </a>
                            </li>
                        @endisset
                        <li>{{$post->title}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- INNER PAGE BANNER END -->
@endsection

@section("body")
    <style>
        .ribbon1 {
            position: absolute;
            right: -5px;
            top: -5px;
            z-index: 1;
            overflow: hidden;
            width: 70px;
            height: 70px;
            text-align: right;
        }

        .ribbon1 span {
            font-size: 10px;
            font-weight: bold;
            color: #FFF;
            text-transform: uppercase;
            text-align: center;
            line-height: 20px;
            transform: rotate(45deg);
            -webkit-transform: rotate(45deg);
            width: 100px;
            display: block;
            background: #605b57;
            background: linear-gradient(#605b57 0%, #605b57 100%);
            box-shadow: 0 3px 10px -5px rgb(96, 91, 87);
            position: absolute;
            top: 19px;
            right: -21px;
        }

        .ribbon1 img {
            display: block;
            width: 100%;
        }

        .ribbon1 span::before {
            content: "";
            position: absolute;
            left: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid #605b57;
            border-right: 3px solid transparent;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #605b57;
        }

        .ribbon1 span::after {
            content: "";
            position: absolute;
            right: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid transparent;
            border-right: 3px solid #605b57;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #605b57;
        }

        .img-rating {
            position: absolute;
            z-index: 1;
            width: 126px;
            margin: 0 auto;
            right: 31%;
            top: 43px;
            background: transparent !important ;
        }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>

        .map {
            width: 100%;
            height: 300px;
        }
        p img{
            max-width: 100% !important;
        }
    </style>
    <form role="form" name="frm_visit" id="frm_visit" method="post">
        {{csrf_field()}}
        <input type="hidden" name="post_id" id="post_id" value="{{$post->id}}">
        <input type="hidden" name="post_type" id="post_type" value="{{$post->post_type}}">
        <input type="hidden" name="category_id" id="category_id" value="{{$post->category_id}}">
    </form>


    <!-- content begin -->
    <div id="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="row p-single">
                        <div class="col-md-3">
                            <div class="p-carousel owl-carousel owl-theme">
                                <img src="{{$post->thumb}}" class="img-fluid" alt="{{$post->title}}">
                            </div>

                        </div>

                        <div class="col-md-9">
                            <div class="p-desc">
                                <a href="/{{$locale}}{{$post->link_address}}"><h3>{{$post->title}}</h3></a>
                                <p>{{$post->excerpt}}</p>
                            </div>
                            <address>
                                <span>{{$address}}</span>
                                <span> {{$phone}} <strong> : {{trans("home.phone")}}</strong></span>
                                <span> {{$manager}} <strong> : {{trans("home.manager")}}</strong></span>
                                <span> {{$mobile}} <strong> : {{trans("home.mobile")}}</strong></span>
                                <span> {{$website}} <strong> : {{trans("home.website")}}</strong></span>
                                <span>
                                    <a href="mailto:">{{$email}}</a>
                                    <strong> : {{trans("home.email")}}</strong>
                                </span>
                                <span> {{$address}} <strong> : {{trans("home.address")}}</strong></span>
                            </address>
                        </div>

                        @if(isset($longitude) && isset($latitude))
                            <div class="col-md-12">
                            <section id="de-map" aria-label="map-container">
                                <div class="container">
                                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                                    <script>
                                        let config = {
                                            minZoom: 8,
                                            maxZoom: 18,
                                        };
                                        // magnification with which the map will start
                                        const zoom = 16;
                                    </script>
                                    <div class="col-md-12" style="padding-bottom: 10px !important;">
                                        <div class="map-container map-fullwidth img-rounded">
                                            <div class="map" id="map"></div>
                                            <script>

                                                // co-ordinates
                                                const lat =  {{$latitude}};
                                                const lng = {{$longitude}};

                                                // calling map
                                                const map = L.map("map", config).setView([lat, lng], zoom);

                                                // Used to load and display tile layers on the map
                                                L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                                                    attribution: '&copy; <a href="/">{{$post->title}}</a>',
                                                }).addTo(map);

                                                // one marker
                                                L.marker([{{$longitude}}, {{$latitude}}]).addTo(map).bindPopup("{{$post->title}}");

                                                setTimeout(function () {
                                                    map.invalidateSize()
                                                }, 3000);
                                            </script>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            </div>
                        @endif

                        <div class="spacer-double"></div>

                        <div class="col-md-12">
{{--                            <nav>--}}
{{--                                <div class="nav nav-tabs" id="nav-tab" role="tablist">--}}
{{--                                    <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab"--}}
{{--                                       href="#nav-home" role="tab" aria-controls="nav-home"--}}
{{--                                       aria-selected="true">{{trans("home.description")}}</a>--}}

{{--                                </div>--}}
{{--                            </nav>--}}

                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                     aria-labelledby="nav-home-tab" style="direction: rtl;"><p>
                                        {!! $post->content !!}
                                    </p></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>


    </div>

@endsection
@push("script")
    <script src="/js/visits.js"></script>
@endpush
