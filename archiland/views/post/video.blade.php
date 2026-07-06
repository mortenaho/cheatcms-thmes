@extends("home::shared.layout",
["title"=>"$post->title ",
"AjaxToken"=>"true",
"captcha"=>true,

])

<?php
$post_meta = collect($post->post_meta);
$external_link_type = $post_meta->firstWhere("meta_key", "external_link_type")->meta_value;
$external_link = $post_meta->firstWhere("meta_key", "external_link")->meta_value;
?>
@section("breadcrumb")
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb-wrap">
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/{{$locale}}">خانه</a></li>
                                <li class="breadcrumb-item"><a href="/{{$locale}}/videos">فیلم ها</a></li>
                                @isset($post->category)
                                    <li>
                                        <a href="/{{$locale}}/category/{{$post->category->id}}/{{$post->category->url_slug}}">
                                            {{$post->category->title}}
                                        </a>
                                    </li>
                                @endisset
                                <li class="breadcrumb-item active" aria-current="page">{{$post->title}}</li>

                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section("body")
    <form role="form" name="frm_visit" id="frm_visit" method="post">
        {{csrf_field()}}
        <input type="hidden" name="post_id" id="post_id" value="{{$post->id}}">
        <input type="hidden" name="post_type" id="post_type" value="{{$post->post_type}}">
        <input type="hidden" name="category_id" id="category_id" value="{{$post->category_id}}">
    </form>
    <!-- page main wrapper start -->
    <div class="shop-main-wrapper section-padding pb-0">
        <div class="container">
            <div class="row">
                <!-- product details wrapper start -->
                <div class="col-lg-12 order-1 order-lg-2">
                    <!-- product details inner end -->
                    <div class="product-details-inner">
                        <div class="row">
                            <div class="col-lg-7">


                                @if($external_link_type==1)
                                    <div id="123456789">
                                        <script type="text/JavaScript" src="https://www.aparat.com/embed/iDW1n?data[rnddiv]=123456789&data[responsive]=yes&titleShow=true">

                                        </script>
                                    </div>
                                @endif

                                @if($external_link_type==3)
                                <video title="{{$post->title}}" controls>
                                    <source src="{{$external_link}}" type="video/mp4">
{{--                                    <source src="movie.ogg" type="video/ogg">--}}
                                    Your browser does not support the video tag.
                                </video>
                                @endif


                            </div>
                            <div class="col-lg-5">
                                <div class="product-details-des" style="direction: rtl;text-align: right;">

                                    <h4 class="product-name">{{$post->title}}</h4>


                                    <p class="pro-desc">{!! $post->content !!}</p>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- product details inner end -->
                </div>
                <!-- product details wrapper end -->
            </div>
        </div>
    </div>
    <!-- page main wrapper end -->

@endsection

@push("script")
    <script src="{{themeAssets("assets/plugin/validation/validate.min.js")}}"></script>
    <script src="{{themeAssets("assets/script/comment.js")}}"></script>
    <script src="/js/visits.js"></script>
@endpush
