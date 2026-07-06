<?php
$certificates = post_get::query([["post_type", "=", "certificate"], ["status", "=", "1"], ["featured", "=", "1"]]);
?>

@if(isset($certificates) && count($certificates)>0)
    <!-- certificates -->
    <section id="section-gallery-carousel" aria-label="section" class="no-top no-bottom" data-bgcolor="#232628">
        <div class="container-fluid">
            <div class="row align-items-center no-gutters">
{{--                <div class="col-md-3 text-center">--}}
{{--                    <div class="spacer-single"></div>--}}
{{--                    <h3 class="no-bottom">{{trans('home.certificates')}}</h3>--}}
{{--                    <div class="spacer-single"></div>--}}
{{--                </div>--}}

                <div class="col-md-12">
                    <div class="owl-custom-nav">
                        <a class="btn-next"></a>
                        <a class="btn-prev"></a>
                    </div>

                    <div id="gallery-carousel-4" class="owl-carousel owl-theme owl-slide">

                        @foreach($certificates as $item)
                        <!-- gallery item -->
                        <div class="item s2">
                            <div class="picframe">
                                <a class="image-popup-no-margins" href="{{$item->thumb}}">
										<span class="overlay-v">
											<span class="pf_text">
												<span class="project-name">{{$item->title}}</span>
											</span>
										</span>
                                    <img class="owl-lazy" data-src="{{$item->thumb}}" alt="{{$item->title}}" />
                                </a>
                            </div>
                        </div>
                        <!-- close gallery item -->
                        @endforeach

                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- certificates -->
@endif
