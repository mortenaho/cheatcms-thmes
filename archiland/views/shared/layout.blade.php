<?php

$post_meta = postMetaObjectToArray($contact_info->post_meta);
$tel_1 = $post_meta["tel_1"];
$tel_2 = $post_meta["tel_2"];
$mobile = $post_meta["mobile"];
$address = $post_meta["address"];
$fax = $post_meta["fax"];
$email = $post_meta["email"];
$latitude = $post_meta["latitude"];
$longitude = $post_meta["longitude"];

$lang = app()->getLocale();

$dir = config("app.siteLang.{$lang}.dir") == "rtl" ? "rtl" : "ltr";
?>
    <!DOCTYPE html>
<html lang="{{app()->getLocale()}}">

<head>
    <meta charset="utf-8">
    <title>{{$title}} | {{isset($post_title)?$post_title:$site->title}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{isset($post_desc)?$post_desc: $site->description}}">
    <meta name="keywords" content="{{isset($post_keywords)?$post_keywords:$site->keywords}}">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>

    <!--[if lt IE 9]>
    <script src="{{themeAssets("assets/js/html5shiv.js")}}"></script>
    <![endif]-->


    <!-- CSS Files
    ================================================== -->
    <link rel="stylesheet" href="/Themes/shared/css/farsi_font/{{$lang}}-font.css?v=0.0.1" type="text/css"/>
    <link rel="stylesheet" href="{{themeAssets("assets/css/style.$dir.css?v.0.0.2")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/plugin.$dir.css?v.0.0.1")}}" type="text/css">

    <link rel="stylesheet" href="{{themeAssets("assets/css/bootstrap.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/jpreloader.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/animate.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/owl.carousel.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/owl.theme.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/owl.transitions.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/magnific-popup.css")}}" type="text/css">
    <!-- custom background -->
    <link rel="stylesheet" href="{{themeAssets("assets/css/bg.css")}}" type="text/css">
    <!-- color scheme -->
    <link rel="stylesheet" href="{{themeAssets("assets/css/colors/yellow.css?v.0.0.1")}}" type="text/css" id="colors">
    <link rel="stylesheet" href="{{themeAssets("assets/css/color.css?v.0.0.1")}}" type="text/css">
    <!-- load fonts -->
    <link rel="stylesheet" href="{{themeAssets("assets/fonts/font-awesome/css/font-awesome.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/fonts/elegant_font/HTML_CSS/style.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/fonts/et-line-font/style.css")}}" type="text/css">
    <!-- revolution slider -->
    <link rel="stylesheet" href="{{themeAssets("assets/rs-plugin/css/settings.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/rev-settings.css")}}" type="text/css">
    <link rel="stylesheet" href="{{themeAssets("assets/css/nice-select.css")}}" type="text/css">

    <link rel="stylesheet" href="{{themeAssets("assets/css/main.css?v.0.0.2")}}" type="text/css">

    <style>
        #subheader {
            background: url({{$site->header_banner}}) top fixed;
        }

        /* TODO move to *.style files later */

        .p-desc p{
            color : #fefefe;
        }

        .address span{
            color : #fefefe;
        }

        .tab-content p  {
            color : #fefefe;
        }

        .tab-content p strong {
            color : #fefefe;
        }
        .widget_text{
            color : #fefefe;
        }

        .post-text p{
            color : #fefefe;
        }

        div.blog-card a.btn-more {
            padding: 3px 25px 3px 25px;
            color : #fefefe !important;
        }

        div.date-box .month{
            color : #fefefe;
        }

        div.about-content p{
            color : #fefefe;
        }
        /* ----------------------------------*/

    </style>

    @stack('css')
</head>

<body id="homepage">
<div id="wrapper" style="overflow: visible !important;">
    <!-- header begin -->
    <div class="mobile-header d-lg-none row mobile-topbar">
        <div class="p-2 ml-4 row">

            <form action="https://google.com/search" class="contact_form  frm_search_mobile">
                <button class="btn-show-search" type="button"><i class="fa fa-search"></i></button>
                <div class="search-input">
                    <input type="text" name="q" id="name" class="form-control input-search-top"
                           placeholder="{{trans("home.search")}}">
                    <button class="btn-search-submit"><i class="fa fa-search"></i></button>
                </div>
                <input type="hidden" name="sitesearch" value="{{request()->url()}}"/>
            </form>

            <select class="lan-select">

                @foreach(config("app.siteLang") as $item)

                    @if($item["active"]=="1")
                    <option @if($item["code"]==app()->getLocale())  selected="selected"
                            @endif value="{{$item["code"]}}"> {{$item["title"]}} {{$item["flag"]}}</option>
                    @endif
                @endforeach
            </select>


        </div>
    </div>
    <header>
        <div class="language-top  d-none   d-lg-block ">
            <select class="lan-select">
                @foreach(config("app.siteLang") as $item)
                    <option @if($item["code"]==app()->getLocale())  selected="selected"
                            @endif value="{{$item["code"]}}">  {{$item["title"]}} {{$item["flag"]}}</option>
                @endforeach
            </select>
        </div>
        <form action="https://google.com/search" class="contact_form top-search-bar d-none   d-lg-block">
            <button class="btn-show-search" type="button"><i class="fa fa-search"></i></button>
            <div class="search-input">
                <input type="text" name="q" id="name" class="form-control input-search-top"
                       placeholder="{{trans("home.search")}}">
                <button class="btn-search-submit"><i class="fa fa-search"></i></button>
            </div>
            <input type="hidden" name="sitesearch" value="{{request()->url()}}"/>
        </form>
        <div class="info">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="column">Working Hours Monday - Friday <span
                                class="id-color"><strong>08:00-16:00</strong></span></div>
                        <div class="column">Toll Free <span class="id-color"><strong>1800.899.900</strong></span></div>
                        <!-- social icons -->
                        <div class="column social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-rss"></i></a>
                            <a href="#"><i class="fa fa-google-plus"></i></a>
                            <a href="#"><i class="fa fa-envelope-o"></i></a>
                        </div>
                        <!-- social icons close -->
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- logo begin -->
                    <div id="logo">
                        <a href="/{{$locale}}">
                            <img class="logo" src="{{$site->header_logo}}" alt="{{$site->site_name}}">
                        </a>
                    </div>
                    <!-- logo close -->

                    <!-- small button begin -->
                    <span id="menu-btn"></span>
                    <!-- small button close -->

                    <!-- mainmenu begin -->
                    {{--nav menu --}}
                    @include("home::shared.nav_menu",["menus"=>$menu])
                    {{--end nave menu --}}

                </div>
            </div>
        </div>
    </header>
    <!-- header close -->


    <!-- content begin -->
    <div id="content" class="no-bottom no-top">

        <!-- revolution slider begin -->
        @if(isset($has_slider))
            <!-- SLIDER START -->
            @include("home::shared._slider",["sliders"=>$sliders])
        @endif
        <!-- revolution slider close -->

        @yield("breadcrumb")
        @yield("body")

        <!-- footer begin -->
        <footer>
            <div class="container">
                <div class="row">

                    <div class="col-md-3">
                        <h3> {{trans("home.contact_us")}}  </h3>
                        <div class="widget widget-address">
                            @if($dir=="rtl")
                                <address>
                                    <span>{{$address}}</span>
                                    <span>
                                            <a href="tel:{{$tel_1}}">
                                        {{$tel_1}}
                                        </a>
                                        <strong> : {{trans("home.phone")}} </strong></span>
                                    <span>
                                        <a href="mailto:{{$email}}">{{$email}}</a>
                                        <strong> : {{trans("home.email")}}</strong>
                                    </span>
                                    {{--                                    <span><a href="#">{{$mobile}}</a><strong> : {{trans("home.mobile")}}</strong></span>--}}
                                </address>
                            @else
                                <address>
                                    <span>{{$address}}</span>
                                    <span><strong>{{trans("home.phone")}} :  </strong>
                                      <a href="tel:{{$tel_1}}">
                                        {{$tel_1}}
                                        </a>
                                    </span>
                                    <span><strong>{{trans("home.fax")}} : </strong>{{$fax}}</span>
                                    <span>
                                        <a href="mailto:{{$email}}"></a>
                                        <strong>{{trans("home.email")}} : </strong>{{$email}}
                                    </span>
                                    {{--                                    <span><a href="#"></a><strong>{{trans("home.mobile")}} : </strong>{{$mobile}}</span>--}}
                                </address>
                            @endif

                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="widget widget_recent_post">
                            <h3> {{trans("home.last_post")}}  </h3>
                            <ul>
                                @foreach(post_get::get_last_post(4) as $item)
                                    <li><a href="/{{$locale}}{{$item->link_address}}">  {{$item->title}}    </a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="widget widget_recent_post">
                            <h3>{{trans("home.useful_links")}} </h3>
                            <ul>
                                <li><a href="/{{$locale}}/services">{{trans("home.services")}}</a></li>
                                <li><a href="/{{$locale}}/portfolio">{{trans("home.portfolio")}}</a></li>
                                <li><a href="/{{$locale}}/about_us">{{trans("home.about_us")}}</a></li>
                                <li><a href="/{{$locale}}/contact_us">{{trans("home.contact_us")}}</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <img src="{{$site->footer_logo}}" class="logo-small" alt="{{$site->site_name}}"><br>
                        {{$site->description}}<br/>
                        <a href="/{{$locale}}/contact_us">
                            <img style="max-width: 240px;border-radius: 8px;" class="lazyload"
                                 data-src="{{themeAssets("assets/images/map.jpg")}}"
                                 alt="{{$address}}">
                        </a>
                    </div>
                </div>
            </div>

            <div class="subfooter">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            {{trans("home.copy_right")}}<span class="id-color"></span>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="social-icons">
                                @foreach(get_social() as $item)
                                    <a href="{{$item->link}}" data-toggle="tooltip" data-placement="left"
                                       title="{{$item->title}}">
                                        <img alt="logo" style="height: 25px;border-radius: 50%" class="lazyload" data-src="{{$item->icon}}">
                                    </a>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="#" id="back-to-top"></a>
        </footer>
        <!-- footer close -->
    </div>
</div>
</body>
<!-- style switcher
================================================== -->
{{--<div id="switcher">--}}
{{--    <span class="custom-close"></span>--}}
{{--    <span class="custom-show"></span>--}}

{{--    <span class="sw-title">Header Style</span>--}}
{{--    <select name="switcher" id="de-header-style">--}}
{{--        <option value="opt-1" selected>Solid</option>--}}
{{--        <option value="opt-2">Transparent</option>--}}
{{--    </select>--}}

{{--    <div class="clearfix"></div>--}}

{{--    <span class="sw-title">Header Color</span>--}}
{{--    <select name="switcher" id="de-header-color">--}}
{{--        <option value="opt-1" selected>Dark</option>--}}
{{--        <option value="opt-2">Light</option>--}}
{{--    </select>--}}

{{--    <div class="clearfix"></div>--}}

{{--    <span class="sw-title">Header Layout</span>--}}
{{--    <select name="switcher" id="de-header-layout">--}}
{{--        <option value="opt-1" selected>Simple</option>--}}
{{--        <option value="opt-2">Extended</option>--}}
{{--    </select>--}}


{{--    <div class="clearfix"></div>--}}

{{--    <span class="sw-title">Menu Style</span>--}}
{{--    <select name="switcher" id="de-menu">--}}
{{--        <option value="opt-1" selected>Dotted Separator</option>--}}
{{--        <option value="opt-2">Line Separator</option>--}}
{{--        <option value="opt-3">Circle Separator</option>--}}
{{--        <option value="opt-4">Square Separator</option>--}}
{{--        <option value="opt-5">Plus Separator</option>--}}
{{--        <option value="opt-6">Strip Separator</option>--}}
{{--        <option value="opt-0">No Separator</option>--}}
{{--    </select>--}}

{{--    <div class="clearfix"></div>--}}

{{--    <span class="sw-title">Color :</span>--}}
{{--    <ul id="de-color">--}}
{{--        <li class="bg1"></li>--}}
{{--        <li class="bg2"></li>--}}
{{--        <li class="bg3"></li>--}}
{{--        <li class="bg4"></li>--}}
{{--        <li class="bg5"></li>--}}
{{--        <li class="bg6"></li>--}}
{{--        <li class="bg7"></li>--}}
{{--        <li class="bg8"></li>--}}
{{--        <li class="bg9"></li>--}}
{{--        <li class="bg10"></li>--}}
{{--    </ul>--}}
{{--</div>--}}
<!-- Javascript Files
================================================== -->
<script src="{{themeAssets("assets/js/jquery.min.js")}}"></script>
<script src="{{themeAssets("assets/js/jpreLoader.js")}}"></script>
<script src="{{themeAssets("assets/js/bootstrap.min.js")}}"></script>
<script src="{{themeAssets("assets/js/jquery.isotope.min.js")}}"></script>
<script src="{{themeAssets("assets/js/easing.js")}}"></script>
<script src="{{themeAssets("assets/js/jquery.flexslider-min.js")}}"></script>
<script src="{{themeAssets("assets/js/jquery.scrollto.js")}}"></script>
<script src="{{themeAssets("assets/js/owl.carousel.js")}}"></script>
<script src="{{themeAssets("assets/js/jquery.countTo.js")}}"></script>
<script src="{{themeAssets("assets/js/classie.js")}}"></script>
<script src="{{themeAssets("assets/js/video.resize.js")}}"></script>
<script src="{{themeAssets("assets/js/wow.min.js")}}"></script>
<script src="{{themeAssets("assets/js/jquery.magnific-popup.min.js")}}"></script>
<script src="{{themeAssets("assets/js/jquery.stellar.min.js")}}"></script>
<script src="{{themeAssets("assets/js/enquire.min.js")}}"></script>
<script src="{{themeAssets("assets/js/cookit.js")}}"></script>
<script src="{{themeAssets("assets/js/designesia.js")}}"></script>
<script src="{{themeAssets("assets/js/jquery.nice-select.min.js")}}"></script>

<!-- SLIDER REVOLUTION SCRIPTS  -->
<script src="{{themeAssets("assets/rs-plugin/js/jquery.themepunch.plugins.min.js")}}"></script>
<script src="{{themeAssets("assets/rs-plugin/js/jquery.themepunch.revolution.min.js")}}"></script>

<!-- Common JS -->
<script src="/Themes/shared/js/loaders/pace.min.js"></script>
<script src="/Themes/shared/js/loaders/blockui.min.js"></script>
<script src="/Themes/shared/js/sweetalert2@8.js"></script>
<script src="/admin_assets/custom/general.js"></script>

{{--<script src="/plugin/validate.min.js"></script>--}}

<!-- COOKIES PLUGIN  -->
<script>

    $(document).ready(function () {
        $(".lan-select").niceSelect();
        $(document).on("change", ".lan-select", function () {
            var local = $(this).val();
            window.location.href = "/" + local;
        })

        lazyLoadImages( $('.lazyload') );

        $(".btn-show-search").click(function () {
            if ($(".search-input").css("display") == "none") {
                $(".search-input").show();
                $(".btn-show-search  i").removeClass("fa-search");
                $(".btn-show-search  i").addClass("fa-close");
            } else {
                $(".search-input").hide();
                $(".btn-show-search i").removeClass("fa-close");
                $(".btn-show-search i").addClass("fa-search");
            }
        });


    })
    // document.addEventListener("contextmenu",
    //     function (e) {
    //
    //             e.preventDefault();
    //
    //     },
    //     false);

    //
    // $( document ).ready(function() {
    //     lazyLoadImages( $('.lazyload') );
    // });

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

@stack('script')

</body>
</html>
