{{--@if(isset($posts) && count($posts)>0)--}}

{{--    <!-- SECTION CONTENT START -->--}}
{{--    <div class="section-full small-device p-t80 p-b50 bg-gray">--}}

{{--        <!-- GALLERY CONTENT START -->--}}
{{--        <div class="container">--}}
{{--            <!-- GALLERY CONTENT START -->--}}
{{--            <div class="portfolio-wrap mfp-gallery work-grid row clearfix">--}}
{{--                @foreach($posts as $item)--}}
{{--                        <?php--}}
{{--                        $post_meta = postMetaObjectToArray($item->post_meta);--}}
{{--                        $price = $post_meta["price"];--}}
{{--                        $discount = $post_meta["discount"];--}}
{{--                        ?>--}}
{{--                        <!-- COLUMNS  -->--}}
{{--                    <div class="masonry-item col-lg-3  col-md-4 col-sm-6 m-b30">--}}
{{--                        <div class="wt-box">--}}
{{--                            <div class="work-hover-grid">--}}
{{--                                <img src="{{$item->thumb}}" alt="{{$item->title}}"/>--}}
{{--                                <div class="work-hover-discription">--}}
{{--                                    <h4>{{$item->title}}</h4>--}}
{{--                                    <h5>{{number_format($price)}}</h5>--}}
{{--                                </div>--}}
{{--                                <a href="/{{$locale}}{{$item->link_address}}"></a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}

{{--            <div class="row">--}}
{{--                <div class="col-md-12">--}}
{{--                    <ul class="pagination m-tb0">--}}

{{--                        <li>--}}
{{--                            <a href="{{$posts->nextPageUrl()}}">--}}
{{--                                <span aria-hidden="true"><i class="fa fa-angle-right"></i></span>--}}
{{--                            </a>--}}
{{--                        </li>--}}
{{--                        @for($i=1;$i<=$posts->lastPage();$i++)--}}

{{--                            @if($i==$posts->currentPage())--}}
{{--                                <li class="active">--}}
{{--                                    <a href="{{$posts->url($i)}}">{{$i}}--}}
{{--                                        <span class="sr-only">(current)</span>--}}
{{--                                    </a>--}}
{{--                                </li>--}}
{{--                            @else--}}
{{--                                <li>--}}
{{--                                    <a href="{{$posts->url($i)}}">--}}
{{--                                        {{$i}}--}}
{{--                                    </a>--}}
{{--                                </li>--}}

{{--                            @endif--}}
{{--                        @endfor--}}
{{--                        <li>--}}
{{--                            <a href="{{$posts->previousPageUrl()}}">--}}
{{--                                <span aria-hidden="true"><i class="fa fa-angle-left"></i></span>--}}
{{--                            </a>--}}
{{--                        </li>--}}

{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--@endif--}}


<div id="content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @if(isset($posts) && count($posts)>0)
                    <ul class="products row">
                        @foreach($posts as $item)
                            <li class="col-xl-4 col-lg-4 col-md-6 product">
                                <div class="p-inner">
                                    <div class="p-images">
                                        <a href="/{{$locale}}{{$item->link_address}}" >
                                            <img src="{{$item->thumb}}" class="pi-1 img-responsive"
                                                 alt="{{$item->title}}">
                                            <img src="{{$item->thumb}}" class="pi-2 img-responsive"
                                                 alt="{{$item->title}}">
                                        </a>
                                    </div>
                                    <a href="/{{$locale}}{{$item->link_address}}" >
                                        <h4>{{$item->title}}</h4>
                                    </a>
                                    <a  href="/{{$locale}}{{$item->link_address}}"
                                        class="btn btn-line p-2 m-t20">{{trans("home.details")}}</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="text-center">
                        <ul class="pagination">
                            <li>
                                <a href="{{$posts->nextPageUrl()}}">
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </li>
                            @for($i=1;$i<=$posts->lastPage();$i++)
                                @if($i==$posts->currentPage())
                                    <li class="active">
                                        <a href="{{$posts->url($i)}}">{{$i}}</a>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{$posts->url($i)}}"> {{$i}} </a>
                                    </li>
                                @endif
                            @endfor
                            <li>
                                <a href="{{$posts->previousPageUrl()}}">
                                    <i class="fa fa-angle-left"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
            <!-- GALLERY CONTENT END -->
{{--            @include("home::shared._post_sidebar",["categories"=>$categories])--}}
        </div>
    </div>
</div>

@push("script")
    <script src="{{themeAssets("assets/script/products.js")}}"></script>
@endpush
