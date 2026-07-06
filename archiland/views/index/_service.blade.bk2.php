<?php
$lang = app()->getLocale();
$services = get_post("service", [["featured", 1],["status", 1],["language",$lang]], 3, ["post_meta"]);
$dir = config("app.siteLang.{$lang}.dir") == "rtl" ? "rtl" : "ltr";
?>
<style>
    .service-title{
        text-align: center;
        color: #fff3cd;
        padding-top: 10px;
        -webkit-text-fill-color: #fff3cd; /* Will override color (regardless of order) */
        /*-webkit-text-stroke: 1px white;*/
        text-shadow: 3px 0 0 #000, 0 -3px 0 #000, 0 3px 0 #000, -3px 0 0 #000;
    }

    .service-item{
        background-size: contain;
        min-height: 210px;
        border-radius: 30px !important;
    }
</style>
@if(isset($services) && count($services)>0)
   <!-- section begin -->
    <section id="section-services" class="de_light" data-bgcolor="#ffffff">
        <div class="wm">SERVICES</div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 offset-md-3 text-center wow fadeInUp">
                    {{--                    <h5 class="s2">All About</h5>--}}
                    <h1>{{trans("home.our_services")}}</h1>
                    <div class="separator"><span><i class="fa fa-square"></i></span></div>
                    <div class="spacer-single"></div>
                </div>

                <div class="col-md-12">
                    <div class="carousel-4-center-dots owl-carousel owl-theme">
                        @foreach($services as $item)

                            <div class="item text-middle text-light"  >
                                <div data-bgimage="url({{$item->thumb}}) center" class="service-item" >
                                    <div class="padding30" >

                                        <h3 class="service-title">
                                            {{$item->title}}
                                        </h3>
{{--                                        <p>{{$item->excerpt}} </p>--}}

                                        <a href="/{{$locale}}{{$item->link_address}}" class="btn-line btn-fullwidth">
                                            {{trans("home.more")}}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- section close -->
@endif
