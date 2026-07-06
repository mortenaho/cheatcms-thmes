<?php

use App\Models\Category;

$lang = app()->getLocale();
$portfolio = Category::with(["posts" => function ($query) {
    $query->where("featured", "1");
}])
    ->where("type", "=", "portfolio")
    ->where("language", "=", $lang)
    ->where("status", "=", "1")
    ->get();
?>

@if(isset($portfolio)  && count($portfolio)>0)

    <!-- OUR WORK CONTENT START -->
    <section id="section-gallery-carousel" aria-label="section" class="no-top no-bottom" data-bgcolor="#232628">
        <div class="container-fluid">
            <div class="row align-items-center no-gutters">
                <div class="col-md-9">
                    <div class="owl-custom-nav">
                        <a class="btn-next"></a>
                        <a class="btn-prev"></a>
                    </div>

                    <div id="gallery-carousel-3" class="owl-carousel owl-theme owl-slide">
                        @foreach($portfolio as $item)
                            @foreach($item->posts as $post)
                                <!-- gallery item -->
                                <div class="item s2">
                                    <div class="picframe">
                                        <a class="image-popup-no-margins" href="{{$post->thumb}}">
										<span class="overlay-v">
											<span class="pf_text">

												    <span class="project-name">{{$post->title}}</span>

											</span>
										</span>
                                        <a href="{{$locale}}{{$post->link_address}}">
                                            <img class="owl-lazy" data-src="{{$post->thumb}}"  alt="{{$post->title}}"/>
                                        </a>
                                        </a>
                                    </div>
                                </div>
                                <!-- close gallery item -->
                            @endforeach
                        @endforeach


                    </div>

                </div>
                <div class="col-md-3 text-center">
                    <div class="spacer-single"></div>
                    <h3 class="no-bottom text-center">{{trans('home.portfolio')}}</h3>
                    <div class="spacer-single"></div>
                </div>
            </div>
        </div>
    </section>
@endif


