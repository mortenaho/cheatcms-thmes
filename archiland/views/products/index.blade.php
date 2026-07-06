@extends("home::shared.layout",
["title"=>"محصولات"
])

@section("breadcrumb")
    {{--{{$site->header_banner}}--}}
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{trans("home.products")}}</h1>
                    <ul class="crumb">
                        <li><a href="/">{{trans("home.home_page")}} </a></li>
                        <li class="sep">/</li>
                        <li>{{trans("home.products")}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- INNER PAGE BANNER END -->
@endsection
@section("body")
    <!-- content begin -->
    <div id="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    @if(isset($categories) && count($categories)>0)
                        <ul class="products row">
                            @foreach($categories as $item)
                                <li class="col-xl-3 col-lg-4 col-md-6 product">
                                    <div class="p-inner">
                                        <div class="p-images">
                                            <a href="/{{$locale}}/category/{{$item->id}}/{{$item->url_slug}}">
                                                <img src="{{$item->icon}}" class="pi-1 img-responsive"
                                                     alt="{{$item->title}}">
                                                <img src="{{$item->icon}}" class="pi-2 img-responsive"
                                                     alt="{{$item->title}}">
                                            </a>
                                        </div>
                                        <a href="/{{$locale}}/category/{{$item->id}}/{{$item->url_slug}}">
                                            <h4>{{$item->title}}</h4>
                                        </a>
                                        <a href="/{{$locale}}/category/{{$item->id}}/{{$item->url_slug}}"
                                           class="btn btn-line p-2 m-t20">{{trans("home.details")}}</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="text-center">
                            <ul class="pagination">
                                <li>
                                    <a href="{{$categories->nextPageUrl()}}">
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                </li>
                                @for($i=1;$i<=$categories->lastPage();$i++)
                                    @if($i==$categories->currentPage())
                                        <li class="active">
                                            <a href="{{$categories->url($i)}}">{{$i}}</a>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{$categories->url($i)}}"> {{$i}} </a>
                                        </li>
                                    @endif
                                @endfor
                                <li>
                                    <a href="{{$categories->previousPageUrl()}}">
                                        <i class="fa fa-angle-left"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@push("script")
    <script src="{{themeAssets("assets/script/products.js")}}"></script>
@endpush
