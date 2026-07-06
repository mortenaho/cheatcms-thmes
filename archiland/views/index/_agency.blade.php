<?php
$lang = app()->getLocale();
$agencies = post_get::query([["post_type", "=", "agency"], ["status", "=", "1"], ["language", "=", "$lang"]]);
$dir = config("app.siteLang.{$lang}.dir") == "rtl" ? "rtl" : "ltr";
?>
<style>
    .box {
        width: 200px;
        height: 300px;
        position: relative;
        border: 1px solid #BBB;
        background: #EEE;
    }

    .ribbon {
        position: absolute;
        right: -5px;
        top: -5px;
        z-index: 1;
        overflow: hidden;
        width: 75px;
        height: 75px;
        text-align: right;
    }

    .ribbon span {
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

    .ribbon span::before {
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

    .ribbon span::after {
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
</style>
@if(isset($agencies) && count($agencies)>0)

    <!--agency section begin -->
    <section id="section-agencies" class="de_light" data-bgcolor="#ffffff">

        <div class="container-fluid">
            <div class="row align-items-center no-gutters">
                <div class="col-md-6 offset-md-3 text-center wow fadeInUp">
                    {{-- <h5 class="s2"> All About </h5> --}}
                    <h1>{{trans("home.agencies")}}</h1>
                    <div class="separator"><span><i class="fa fa-square"></i></span></div>
                    <div class="spacer-single"></div>
                </div>

                <div class="col-md-12 ">
                    <div class="owl-custom-nav">
                        <a class="btn-next"></a>
                        <a class="btn-prev"></a>
                    </div>
                    <div class="carousel-4-center-dots owl-carousel owl-theme">
                        @foreach($agencies as $item)

                                <?php
                                $manager = $mobile = $phone = $website = $address = $latitude = $longitude = $email = $instagram = "";
                                $post_meta = postMetaObjectToArray($item->post_meta);
                                if ($post_meta != null && !empty($post_meta)) {
                                    if (isset($post_meta["manager"])) {
                                        $manager = $post_meta["manager"];
                                    }
                                    if (isset($post_meta["mobile"])) {
                                        $mobile = $post_meta["mobile"];
                                    }
                                    if (isset($post_meta["phone"])) {
                                        $phone = $post_meta["phone"];
                                    }
                                    if (isset($post_meta["website"])) {
                                        $website = $post_meta["website"];
                                    }
                                    if (isset($post_meta["address"])) {
                                        $address = $post_meta["address"];
                                    }
                                    if (isset($post_meta["latitude"])) {
                                        $latitude = $post_meta["latitude"];
                                    }
                                    if (isset($post_meta["longitude"])) {
                                        $longitude = $post_meta["longitude"];
                                    }
                                    if (isset($post_meta["email"])) {
                                        $email = $post_meta["email"];
                                    }
                                    if (isset($post_meta["instagram"])) {
                                        $instagram = $post_meta["instagram"];
                                    }
                                }
                                ?>
                            <div class="item text-middle text-light">
                                <div style="border: 4px solid #d89875;border-radius: 30px ">
                                    <div class="padding40">
                                        @if($item->featured==1)
                                            <div class="ribbon">
                                                <span>
                                                    <img class="lazyload" data-src="{{themeAssets("assets/images/ratings.png")}}"/>
                                                </span>
                                            </div>
                                        @endif
                                        <img class="owl-lazy" data-src="{{$item->thumb}}" alt="{{$item->title}}"
                                             style="margin: 0 auto;max-height: 120px;height:120px;width:120px;border-radius: 50%"/>
                                        <h3 style="text-align: center;color: #7d6127;padding-top: 10px;min-height: 60px">
                                            {{$item->title}}
                                        </h3>
                                        <span
                                            style="display: block;color: #7d6127">{{trans("home.manager")}} :  {{$manager}}</span>
                                        <span style="display: block;color: #7d6127">{{trans("home.phone")}} :
                                            <a href="tel:{{$phone}}">{{$phone}}</a>
                                        </span>
                                        <span style="display: block;color: #7d6127">{{trans("home.email")}} :
                                            <a href="mailto:{{$email}}">{{$email}}</a>
                                        </span>
                                        <div style="display: inline-block;width: 100%;text-align: center;padding: 8px">
                                            <a href="whatsapp://send?abid={{$mobile}}&text="
                                               data-toggle="tooltip" data-placement="left" title="WhatsApp">
                                                <img alt="logo"  class="lazyload"
                                                     style="height: 35px;width: 35px;border-radius: 50%;display: inline-block !important;"
                                                     data-src="{{themeAssets("assets/images/whatsapp.png")}}">
                                            </a>
                                            <a href="{{$website}}" target="_blank"
                                               data-toggle="tooltip" data-placement="left" title="Website">
                                                <img alt="logo" class="lazyload"
                                                     style="height: 35px;width: 35px;border-radius: 50%;display: inline-block !important;"
                                                     data-src="{{themeAssets("assets/images/website.png")}}">
                                            </a>
                                            @if($instagram !="")
                                            <a href="{{$instagram}}" target="_blank"
                                               data-toggle="tooltip" data-placement="left" title="Website">
                                                <img alt="logo" class="lazyload"
                                                     style="height: 35px;width: 35px;border-radius: 50%;display: inline-block !important;"
                                                     data-src="{{themeAssets("assets/images/instagram.png")}}">
                                            </a>
                                            @endif
                                        </div>
                                        <a href="/{{$locale}}{{$item->link_address}}" class="btn-line btn-fullwidth"
                                           style="color:#7d6127">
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
    <!--agency section close -->
@endif
