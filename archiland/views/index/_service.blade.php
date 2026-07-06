<?php
$lang = app()->getLocale();
$services = get_post("service", [["featured", 1], ["status", 1], ["language", $lang]], 6, ["post_meta"]);
$dir = config("app.siteLang.{$lang}.dir") == "rtl" ? "rtl" : "ltr";
$i = 0;
?>

@if(isset($services) && count($services)>0)
    <!-- section begin -->
    <section id="section-steps" data-bgcolor="#f9f9f9">
        <div class="container">
            <div class="row">
                @foreach($services as $item)
                    @php
                        $delay = (0.2) * $i;
                        $i++;
                        $x = $i % 4;
                    @endphp

                    <div class="col-md-3 wow fadeInUp" data-wow-delay="{{$delay}}s">
                        <div class="de-team-contact">
                            <img   data-src="{{$item->thumb}}" class="img-responsive lazyload"
                                 style="width: 100%;border-radius: 50px"
                                 alt="{{$item->title}}"/>
                            <h3 class="text-center">{{$item->title}}</h3>
                            {{--                       <div class="dtc-phone">1-208-333-9296</div>--}}
                            {{--                       <a class="btn-custom text-light" href="mailto:contact@archi.com">Email me</a>--}}
                        </div>
                    </div>
                    @if($i % 4 ==0)
                        <div class="spacer-single"></div>
                    @endif
                @endforeach


            </div>
        </div>
    </section>
    <!-- section close -->
@endif
