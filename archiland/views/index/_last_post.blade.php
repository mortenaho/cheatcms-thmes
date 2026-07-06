@if(isset($last_post) && count($last_post)>0)
    <!-- OUR BLOG START -->
    <section id="section-why-choose-us-2">

        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3  text-center wow fadeInUp">
                    <h1> {{trans('home.last_articles')}}</h1>
                    <div class="separator"><span><i class="fa fa-square"></i></span></div>
                    <div class="spacer-single"></div>
                </div>

                <div class="clearfix"></div>
                @foreach($last_post as $item)
                    <div class="col-lg-4 mb30 wow fadeInUp" data-wow-delay="0s">
                        <a href="/{{$locale}}{{$item->link_address}}">
                            <img data-src="{{$item->thumb}}" class="img-responsive lazyload" alt="{{$item->title}}">
                        </a>
                        <div class="text padding30" data-bgcolor="#ffffff" style="height: 200px;">
                            <a href="/{{$locale}}{{$item->link_address}}">
                                <h3>
                                        {{$item->title}}
                                </h3>
                            </a>
                            <p style="color:#071d3c; ">{{$item->excerpt}}</p>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>

    </section>
    <!-- OUR BLOG END -->
@endif
