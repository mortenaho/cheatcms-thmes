@extends("home::shared.layout",
["title"=>"$title",
"AjaxToken"=>"true"
])


@section("breadcrumb")
<section id="subheader" data-speed="8" data-type="background">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{$title}}</h1>
                <ul class="crumb">
                    <li><a href="/">{{trans("home.home_page")}} </a></li>
                    <li class="sep">/</li>
                    <li>{{$title}}</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- INNER PAGE BANNER END -->
@endsection

@section("body")
    <div id="content">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="row" style="direction: {{$dir}}">
                        @if(isset($posts) && $posts->count()>0)
                            <!-- COLUMNS 2 -->
                            @foreach($posts as $item)
                                <div class="col-md-4">
                                    <div class="post-image">
                                        <img class="img-post-thumb-card" src="{{$item->thumb}}" alt="{{$item->title}}"/>
                                        <div class="date-box blog-date-box">
                                            @php
                                                $dateEnNum =   faNumberToEn($item->reg_date);
                                                $day= substr($dateEnNum,8,2);
                                                $month= substr($dateEnNum,5,2);
                                                $monthName = monthToName($month);
                                            @endphp
                                            {{--                                        <div class="day">{{$item->reg_date}}</div>--}}
                                            {{--                                        <div class="month">{{$item->author}}</div>--}}
                                            <div class="day text-center">{{$day}}</div>
                                            <div class="month">{{$monthName}}</div>

                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3 blog-card">

                                        <div class="post-text pt-2">
                                            <h6 style="height: 40px;font-size: 14px;  line-height: 24px;">
                                                <a href="/{{$locale}}{{$item->link_address}}">
                                                    {{$item->title}}
                                                </a>
                                            </h6>
                                            <p style="height: 105px;direction: {{$dir}}">
                                                {{str_limit($item->excerpt,100)}}
                                            </p>
                                        </div>
                                        <a
                                            href="/{{$locale}}{{$item->link_address}}"
                                            class="btn-more">{{trans("home.more")}}</a>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                    </div>

                    <div class="col-md-12 text-center">
                        <ul class="pagination m-tb0 mt-5">

                            <li>
                                <a href="{{$posts->nextPageUrl()}}">
                                    <span aria-hidden="true"><i class="fa fa-angle-right"></i></span>
                                </a>
                            </li>
                            @for($i=1;$i<=$posts->lastPage();$i++)

                                @if($i==$posts->currentPage())
                                    <li class="active">
                                        <a href="{{$posts->url($i)}}">{{$i}}
                                            <span class="sr-only">(current)</span>
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{$posts->url($i)}}">
                                            {{$i}}
                                        </a>
                                    </li>

                                @endif
                            @endfor
                            <li>
                                <a href="{{$posts->previousPageUrl()}}">
                                    <span aria-hidden="true"><i class="fa fa-angle-left"></i></span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
                <!-- GALLERY CONTENT END -->
                @include("home::shared._articles_sidebar",["categories"=>$categories])
            </div>
        </div>
    </div>
@endsection
@push("script")

@endpush
