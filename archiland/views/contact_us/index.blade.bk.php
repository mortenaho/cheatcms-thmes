@extends("home::shared.layout",
["title"=>"تماس با ما","AjaxToken"=>true
,"captcha"=>true
])

{{--<div class="section-content overlay-wraper ">--}}
@section("breadcrumb")
    <!-- INNER PAGE BANNER -->
    {{--    {{$site->header_banner}}--}}
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{trans("home.contact_us")}}</h1>
                    <ul class="crumb">
                        <li><a href="/{{app()->getLocale()}}">{{trans("home.home_page")}}</a></li>
                        <li class="sep">/</li>
                        <li>{{trans("home.contact_us")}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- INNER PAGE BANNER END -->
@endsection
@section("body")
    <link rel="stylesheet"  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>

        #map{
            width: 100%;
            height: 400px;
        }

        .validation-invalid-label, .validation-valid-label {
            margin-top: .5rem;
            margin-bottom: .5rem;
            display: block;
            color: #f44336;
            position: relative;
            padding-right: 1.625rem
        }

        .validation-valid-label {
            color: #4caf50
        }

        .validation-invalid-label:before, .validation-valid-label:before {
            font-family: icomoon;
            font-size: 1rem;
            position: absolute;
            top: .12502rem;
            right: 0;
            display: inline-block;
            line-height: 1;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale
        }

        .validation-invalid-label:empty, .validation-valid-label:empty {
            display: none
        }

        .validation-invalid-label:before {
            content: ""
        }

        .validation-valid-label:before {
            content: ""
        }


    </style>

    <div id="content" class="no-top">
        <section id="de-map" aria-label="map-container">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="map-container map-fullwidth img-rounded">
                            <div id="map" ></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container">
            <div class="row">

                <div class="col-md-8">
                    <h3>{{trans("home.get_in_touch_with_us")}}</h3>
                    <form name="contactForm" id='contact_form' method="post">
                        {{csrf_field()}}
                        <div class="row">
                            <div class="col-md-6">
                                <div id='name_error' class='error'>نام</div>
                                <div>
                                    <input type='text' name='full_name' id='full_name' class="form-control"
                                           placeholder="{{trans("home.name")}}">
                                </div>

                                <div id='email_error' class='error'>{{trans("home.email")}}</div>
                                <div>
                                    <input type='text' name='email' id='email' class="form-control"
                                           placeholder="{{trans("home.email")}}">
                                </div>
                                <div>
                                    <input type="text" name="subject" id="subject" class="form-control"
                                           placeholder="{{trans("home.subject")}}"/>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div id='message_error' class='error'>{{trans("home.message")}} </div>
                                <div>
                                    <textarea name='message' id='message' class="form-control"
                                              placeholder="{{trans("home.message")}} "></textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <p id='submit'>
                                    <input type='submit' id='send_message' value='{{trans("home.send_message")}}'
                                           class="btn btn-line">
                                </p>
                                <div id='mail_success' class='success'>{{trans("home.send_success_message")}}</div>
                                <div id='mail_fail' class='error'>{{trans("home.send_message_error")}}
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div id="sidebar" class="col-md-4">

                    <div class="widget widget_text">
                        <h3>{{trans("home.contact_info")}}</h3>
                        @foreach($contact_infos as $contact_info_item)
                            @php
                                $post_meta = postMetaObjectToArray($contact_info_item->post_meta);
                                $tel_1 = $post_meta["tel_1"];
                                $tel_2 = $post_meta["tel_2"];
                                $mobile = $post_meta["mobile"];
                                $address = $post_meta["address"];
                                $fax = $post_meta["fax"];
                                $email = $post_meta["email"];
                                $latitude = $post_meta["latitude"];
                                $longitude = $post_meta["longitude"];
                            @endphp
                        @endforeach
                        <address>
                            <span>{{$address}}</span>
                            <span><strong>{{trans("home.phone")}}:</strong>{{$tel_1}}</span>
                            <span><strong>{{trans("home.fax")}}:</strong>{{$fax}}</span>
                            <span><strong>{{trans("home.mobile")}}:</strong>{{$mobile}}</span>
                            <span><strong>{{trans("home.email")}}:</strong>
                                <a href="mailto:{{$email}}">{{$email}}</a>
                            </span>
                        </address>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@push("script")

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>

        let config = {
            minZoom: 8,
            maxZoom: 18,
        };
        // magnification with which the map will start
        const zoom = 16;
        // co-ordinates
        const lat = {{$longitude}};
        const lng = {{$latitude}};

        // calling map
        const map = L.map("map", config).setView([lat, lng], zoom);

        // Used to load and display tile layers on the map
        // Most tile servers require attribution, which you can set under `Layer`
        L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution:'&copy; <a href="/">{{$site->title}}</a>',
        }).addTo(map);

        // one marker
        L.marker([{{$longitude}}, {{$latitude}}]).addTo(map).bindPopup("{{$site->title}}");
        setTimeout(function(){ map.invalidateSize()}, 1000);
    </script>
    <script src="/admin_assets/global_assets/js/plugins/forms/validation/validate.min.js"></script>
    <script src="/admin_assets/custom/general.js"></script>
    <script src="{{themeAssets("assets/script/contact_us.js")}}"></script>

@endpush
