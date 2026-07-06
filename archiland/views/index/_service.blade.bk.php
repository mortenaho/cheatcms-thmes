<?php
$lang = app()->getLocale();
$services = get_post("service", [["featured", 1],["status", 1],["language",$lang]], 3, ["post_meta"]);
$dir = config("app.siteLang.{$lang}.dir") == "rtl" ? "rtl" : "ltr";
?>

@if(isset($services) && count($services)>0)

    <section id="section-about" >
        <div class="container">
            <div class="row" style="direction: {{$dir}}">
                <?php
                $col_size = 3;
                $service_count = count($services);
                if ($service_count % 3 == 0) {
                    $col_size = 4;
                }
                ?>
                <div class="col-md-12  text-center wow fadeInUp">
                    <h1> {{trans("home.our_services")}}  </h1>
                    <div class="separator"><span><i class="fa fa-circle"></i></span></div>
                    <div class="spacer-single"></div>
                </div>

                @foreach($services as $item)
                <div class="col-md-{{$col_size}} wow fadeInLeft" style="margin-top: 15px;">
                    <h3><span class="id-color">{{$item->title}}</span> </h3>
{{--                    {{$item->excerpt}}--}}
                    <div class="spacer-single"></div>
                    <a class="image-popup-no-margins" href="{{$item->thumb}}">
                        <img src="{{$item->thumb}}" class="img-responsive" alt="{{$item->title}}">
                    </a>
                    <a  href="/{{$locale}}{{$item->link_address}}"
                        class="btn btn-primary mt-3 p-2"
                        data-hover="{{trans("home.more")}}">{{trans("home.more")}}</a
                    >
                </div>
                @endforeach


            </div>
        </div>
    </section>

@endif
