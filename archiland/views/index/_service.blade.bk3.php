<?php
$lang = app()->getLocale();
$services = get_post("service", [["featured", 1],["status", 1],["language",$lang]], 6, ["post_meta"]);
$dir = config("app.siteLang.{$lang}.dir") == "rtl" ? "rtl" : "ltr";
$i = 0;
?>

@if(isset($services) && count($services)>0)
   <!-- section begin -->
   <section id="section-highlight">
       <div class="container">
           <div class="row">
               <div class="col-md-6 offset-md-3 text-center wow fadeInUp">
                   <h1>{{trans("home.our_services")}}</h1>
                   <div class="separator"><span><i class="fa fa-circle"></i></span></div>
                   <div class="spacer-single"></div>
               </div>

               @foreach($services as $item)
                   @php
                      $delay = (0.25) * $i;
                      $i++;
                      $x = $i % 3;
                   @endphp

                   <div class="col-lg-4 wow fadeIn" data-wow-delay="{{$delay}}s">
                       <div class="box-number">
{{--                           <i class="bg-color text-light icon_lifesaver"></i>--}}
                           <img src="{{$item->thumb}}" alt="{{$item->title}}"
                                class="bg-color icon_lifesaver"
                                style="border-radius: 50px;width: 80px;height: 80px" />
                           <div class="text" style="margin-top: -60px;">
                               <h3><span>{{$item->title}}</span></h3>
                               <p>{{$item->excerpt}}</p>
                           </div>
                       </div>
                   </div>

                   @if($i % 3 ==0)
                      <div class="spacer-single"></div>
                    @endif
               @endforeach

           </div>
       </div>
   </section>
   <!-- section close -->
@endif
