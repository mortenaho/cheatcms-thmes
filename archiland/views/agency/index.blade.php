@extends("home::shared.layout",
["title"=>trans("home.agencies")
])

@section("breadcrumb")

    {{--{{$site->header_banner}}--}}
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{trans("home.agencies")}}</h1>
                    <ul class="crumb">
                        <li><a href="/">{{trans("home.home_page")}} </a></li>
                        <li class="sep">/</li>
                        <li>{{trans("home.agencies")}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- INNER PAGE BANNER END -->
@endsection
@section("body")
    <style>
        .ribbon1 {
            position: absolute;
            right: -5px;
            top: -5px;
            z-index: 1;
            overflow: hidden;
            width: 70px;
            height: 70px;
            text-align: right;
        }

        .ribbon1 span {
            font-size: 10px;
            font-weight: bold;
            color: #FFF;
            text-transform: uppercase;
            text-align: center;
            line-height: 20px;
            transform: rotate(45deg);
            -webkit-transform: rotate(45deg);
            width: 100px;
            display: block;
            background: #605b57;
            background: linear-gradient(#605b57 0%, #605b57 100%);
            box-shadow: 0 3px 10px -5px rgb(96, 91, 87);
            position: absolute;
            top: 19px;
            right: -21px;
        }

        .ribbon1 img {
            display: block;
            width: 100%;
        }

        .ribbon1 span::before {
            content: "";
            position: absolute;
            left: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid #605b57;
            border-right: 3px solid transparent;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #605b57;
        }

        .ribbon1 span::after {
            content: "";
            position: absolute;
            right: 0px;
            top: 100%;
            z-index: -1;
            border-left: 3px solid transparent;
            border-right: 3px solid #605b57;
            border-bottom: 3px solid transparent;
            border-top: 3px solid #605b57;
        }

        .img-rating {
            position: absolute;
            z-index: 1;
            width: 126px;
            margin: 0 auto;
            right: 31%;
            top: 43px;
            background: transparent !important ;
        }
    </style>
    <!-- content begin -->
    <div id="content">
        <div class="container">
            <div class="row">

                <div class="col-md-12">
                    @if(isset($agencies) && count($agencies)>0)
                        <ul class="products row">
                            @foreach($agencies as $item)
                                    <?php
                                    $manager = $mobile = $phone = $website = $address = $latitude = $longitude =$email=$instagram= "";
                                    $post_meta = postMetaObjectToArray($item->post_meta);
                                    if ($post_meta != null && !empty($post_meta)) {
                                        if (isset($post_meta["manager"])) {
                                            $manager = $post_meta["manager"];
                                        }
                                        if (isset($post_meta["mobile"])) {
                                            $mobile = $post_meta["mobile"];
                                        }
                                        if (isset($post_meta["phone"])) {
                                            $phone = $post_meta["phone"];
                                        }
                                        if (isset($post_meta["website"])) {
                                            $website = $post_meta["website"];
                                        }
                                        if (isset($post_meta["address"])) {
                                            $address = $post_meta["address"];
                                        }
                                        if (isset($post_meta["latitude"])) {
                                            $latitude = $post_meta["latitude"];
                                        }
                                        if (isset($post_meta["longitude"])) {
                                            $longitude = $post_meta["longitude"];
                                        }
                                        if (isset($post_meta["email"])) {
                                            $email = $post_meta["email"];
                                        }
                                        if (isset($post_meta["instagram"])) {
                                            $instagram = $post_meta["instagram"];
                                        }
                                    }
                                    ?>
                                <li class="col-xl-3 col-lg-4 col-md-6 product">

                                    <div class="p-inner">
                                        @if($item->featured==1)
                                            <div class="ribbon">
                                                <span>
                                                    <img class="img-rating"
                                                         src="{{themeAssets("assets/images/ratings.png")}}"/>
                                                </span>
                                            </div>
                                        @endif
                                        <div class="p-images">
                                            <a href="/{{$locale}}{{$item->link_address}}">
                                                <img src="{{$item->thumb}}" class="pi-1 img-responsive"
                                                     alt="{{$item->title}}">
                                                <img src="{{$item->thumb}}" class="pi-2 img-responsive"
                                                     alt="{{$item->title}}">
                                            </a>
                                        </div>
                                        <a href="/{{$locale}}{{$item->link_address}}">
                                            <h4>{{$item->title}}</h4>
                                        </a>
                                        <a href="/{{$locale}}{{$item->link_address}}"
                                           class="btn btn-line p-2 m-t20">{{trans("home.details")}}</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                    @endif
                </div>


            </div>
        </div>


    </div>

@endsection

@push("script")
    <script src="{{themeAssets("assets/script/agencies.js")}}"></script>
@endpush
