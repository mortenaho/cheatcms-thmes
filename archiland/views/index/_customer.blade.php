<!-- section begin -->
<section id="section-testimonial-coworking" data-bgimage="url(images-webstudio/bg/1.jpg)" class="text-light" data-stellar-background-ratio=".1">
{{--    <div class="wm">VENDORS</div>--}}
    <div class="container">
        <div class="row">

            <div class="spacer-double"></div>

            <div class="col-md-12 wow fadeInUp" data-wow-delay="0s">
                <div id="logo-carousel" class="owl-carousel owl-theme">

                    @foreach($customer as $item)
                        <img class="owl-lazy img-responsive" data-src="{{$item->thumb}}"  alt="{{$item->title}}">
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</section>
<!-- section close -->
