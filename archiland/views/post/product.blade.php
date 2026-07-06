@extends("home::shared.layout",
["title"=>"$post->title ",
"AjaxToken"=>"true",
"captcha"=>true,

])

<?php
$post_meta = collect($post->post_meta);

$price = "";
$discount = "";
$quantity = "";
$unit = "";
$technicalContent="";
if ($post_meta->firstWhere("meta_key", "price") != null) {
    $price = $post_meta->firstWhere("meta_key", "price")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "discount") != null) {
    $discount = $post_meta->firstWhere("meta_key", "discount")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "quantity") != null) {
    $quantity = $post_meta->firstWhere("meta_key", "quantity")->meta_value;
}
if ($post_meta->firstWhere("meta_key", "unit") != null) {
    $unit = $post_meta->firstWhere("meta_key", "unit")->meta_value;
}

if ($post_meta->firstWhere("meta_key", "technicalContent") != null) {
    $technicalContent = $post_meta->firstWhere("meta_key", "technicalContent")->meta_value;
}

$GLOBALS["product_category"] = $categories;
function categoryList($parent, $margin_right = 1)
{
    $category = $GLOBALS["product_category"]->where("parent", "=", $parent)->all();
    foreach ($category as $item) {
        if ($item->has_child === 1) {
            if ($item->parent > 0) {
                $class = "mr-$margin_right";
            } else {
                $class = "";
            }
            echo '<li  class="' . $class . '" ><a href="/' . app()->getLocale() . '/category/' .
                $item->id . '/' . $item->url_slug . '">' . $item->title . '</a></li>';
            categoryList($item->id, $margin_right + 2);
        } else {
            if ($item->parent > 0) {
                $class = "mr-$margin_right";
            } else {
                $class = "";
            }
            echo '<li class="' . $class . '"><a href="/' . app()->getLocale() . '/category/' . $item->id . '/' .
                $item->url_slug . '">' . $item->title . '</a></li>';
        }
    }
}

?>


@section("breadcrumb")
    {{--    {{$site->header_banner}}--}}
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{$post->title}}</h1>
                    <ul class="crumb">
                        <li><a href="/{{$locale}}/">خانه</a></li>
                        <li><a href="/{{$locale}}/products">محصولات</a></li>
                        @isset($post->category)
                            <li>
                                <a href="/{{$locale}}/category/{{$post->category->id}}/{{$post->category->url_slug}}">{{$post->category->title}}</a>
                            </li>
                        @endisset
                        <li>{{$post->title}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- INNER PAGE BANNER END -->
@endsection

@section("body")

    <form role="form" name="frm_visit" id="frm_visit" method="post">
        {{csrf_field()}}
        <input type="hidden" name="post_id" id="post_id" value="{{$post->id}}">
        <input type="hidden" name="post_type" id="post_type" value="{{$post->post_type}}">
        <input type="hidden" name="category_id" id="category_id" value="{{$post->category_id}}">
    </form>
    @php
        $post_meta = postMetaObjectToArray($contact_info->post_meta);
        $tel_1 = $post_meta["tel_1"];
        $tel_2 = $post_meta["tel_2"];
        $mobile = $post_meta["mobile"];
    @endphp
        <!-- content begin -->
    <div id="content">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="row p-single">
                        <div class="col-md-6">
                            <div class="p-carousel owl-carousel owl-theme">
                                <img src="{{$post->thumb}}" class="img-fluid" alt="{{$post->title}}">
                                @if(isset($post->attachments) && $post->attachments->count()>0)
                                    @foreach($post->attachments as $item)
                                        <img src="{{$item->file}}" class="img-fluid" alt="">
                                    @endforeach
                                @endif
                            </div>
                            <div class="p-carousel-thumb owl-carousel owl-theme mt20">
                                <img src="{{$post->thumb}}" class="img-fluid" alt="{{$post->title}}">
                                @if(isset($post->attachments) && $post->attachments->count()>0)
                                    @foreach($post->attachments as $item)
                                        <img src="{{$item->file}}" class="img-fluid" alt="">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-desc">
                                <a href="/{{$locale}}{{$post->link_address}}"><h3>{{$post->title}}</h3></a>
                                {{--                                <div class="p-rating">--}}
                                {{--                                    <i class="fa fa-star checked"></i>--}}
                                {{--                                    <i class="fa fa-star checked"></i>--}}
                                {{--                                    <i class="fa fa-star checked"></i>--}}
                                {{--                                    <i class="fa fa-star checked"></i>--}}
                                {{--                                    <i class="fa fa-star"></i>--}}
                                {{--                                </div>--}}
                                {{--                                <div class="price" style="direction: rtl;"> ریال  {{number_format($price)}}  </div>--}}
                                <p>{{$post->excerpt}}</p>

                                {{--                                <h6 class="text-light  mb10">تعداد درخواستی</h6>--}}
                                {{--                                <span class="f-input-number-decrement">–</span><input class="f-input-number" type="text"--}}
                                {{--                                                                                      value="1" min="0" max="10"><span--}}
                                {{--                                    class="f-input-number-increment">+</span>--}}
                                {{--                                <div class="spacer-single"></div>--}}
                                {{--                                <button onclick="addToCart({{$post->id}});" class="btn btn-line">افزودن به سبد خرید</button>--}}
                            </div>
                        </div>

                        <div class="spacer-double"></div>

                        <div class="col-md-12">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab"
                                       href="#nav-home" role="tab" aria-controls="nav-home"
                                       aria-selected="true">{{trans("home.description")}}</a>
                                    @if($technicalContent !=="")
                                    <a class="nav-item nav-link" id="nav-technical-specifications-tab" data-toggle="tab"
                                       href="#nav-technical-specifications" role="tab" aria-controls="nav-technical-specifications" aria-selected="false">
                                        {{trans("home.technical_specification")}}
                                    </a>
                                    @endif
                                </div>
                            </nav>

                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                     aria-labelledby="nav-home-tab" style="direction: rtl;">
                                    <p>
                                        {!! $post->content !!}
                                    </p>
                                </div>
                                @if($technicalContent !=="")
                                    <div class="tab-pane fade" id="nav-technical-specifications" role="tabpanel"
                                         aria-labelledby="nav-technical-specifications-tab">
                                        <p>
                                            {!! $technicalContent !!}
                                        </p>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

                <div id="sidebar" class="col-md-3">
                    <div class="widget widget_top_rated_product">
                        <h4>{{trans("home.similar_products")}}</h4>
                        <ul>


                            @if(isset($similarProducts) && $similarProducts->count()>0)
                                @foreach($similarProducts as $similarProduct)

                                    <li>
                                        <img src="{{$similarProduct->thumb}}" alt="">
                                        <div class="text">
                                            {{$similarProduct->title}}
                                            <div class="p-rating">
                                                <i class="fa fa-star checked"></i>
                                                <i class="fa fa-star checked"></i>
                                                <i class="fa fa-star checked"></i>
                                                <i class="fa fa-star checked"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <div class="price">$420</div>
                                        </div>
                                    </li>
                                @endforeach
                            @endif

                        </ul>
                    </div>

                    <div class="widget widget_category">
                        <h4>{{trans("home.products_categorization")}}</h4>
                        <ul>
                            @if(isset($categories) && $categories->count()>0)

                                {{--                                    <li>--}}
                                {{--                                        <a href="/{{$locale}}/category/{{$category->id}}/{{$category->url_slug}}">{{$category->title}}</a>--}}
                                {{--                                    </li>--}}
                                    <?php categoryList(0); ?>

                            @endif
                        </ul>
                    </div>
                </div>

            </div>
        </div>


    </div>

@endsection
@push("script")
    {{--    <script src="{{themeAssets("assets/plugin/validation/validate.min.js")}}"></script>--}}
    <script src="{{themeAssets("assets/script/comment.js")}}"></script>
    {{--    <script src="/admin_assets/global_assets/js/plugins/forms/validation/validate.min.js"></script>--}}
    <script src="{{themeAssets("assets/script/shop.js")}}"></script>
    <script src="/js/visits.js"></script>
@endpush
