<?php
$post_meta = collect($post->post_meta);
$template="";
$page_content="";
if ($post_meta->firstWhere("meta_key", "template") != null) {
    $template = $post_meta->firstWhere("meta_key", "page_content")->meta_value;
}

if ($post_meta->firstWhere("meta_key", "unit") != null) {
    $page_content = $post_meta->firstWhere("meta_key", "unit")->meta_value;
}

?>

@section("post_meta")
    <meta name=keywords itemprop=keywords content="{{$post->keywords}}">
    <link rel=canonical href="{{url()->current()}}">
    <meta property=og:locale content=fa_IR>
    <meta property=og:type content=article>
    <meta property=og:title content="{{$post->title}}">
    <meta property=og:description
          content="{{$post->excerpt}}">
    <meta property=og:url content="{{url()->current()}}">
    <meta property=og:site_name content="{{$site->title}}">
    <meta property=og:image content="{{$post->thumb}}">
    <meta name=twitter:card content=summary>
    <meta name=twitter:description
          content="{{$post->excerpt}}">
    <meta name=twitter:title content="{{$post->title}}">
    <meta name=twitter:image content="{{$post->thumb}}">

@stop
@section("breadcrumb")
    <section id="subheader" data-speed="8" data-type="background">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{$post->title}}</h1>
                    <ul class="crumb">
                        <li><a href="/">{{trans("home.home_page")}} </a></li>
                        <li class="sep">/</li>
                        <li>{{$post->title}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection

@section("body")

    <form role="form" name="frm_visit" id="frm_visit" method="post">
        {{csrf_field()}}
        <input type="hidden" name="post_id" id="post_id" value="{{$post->id}}">
        <input type="hidden" name="post_type" id="post_type" value="{{$post->post_type}}">
        <input type="hidden" name="category_id"  id="category_id" value="0">
    </form>

    <!-- SECTION CONTENT START -->
    <div id="content">
        <div class="container">
            <div class="row">

                <div class="col-md-12">

                        <div class="post-content">
                            @if(isset($post->thumb) && $post->thumb !="" )
                                <div class="post-image">
                                    <img src="{{$post->thumb}}" alt="{{$post->title}}"/>
                                </div>
                            @endif
                            <div class="post-text">
                                <h3><a href="/{{$locale}}{{$post->link_address}}">{{$post->title}}</a></h3>

                                <p>{!! $post->content !!}</p>
                            </div>
                        </div>


                </div>


            </div>


        </div>
    </div>
    <!-- SECTION CONTENT END -->
@endsection
@push("script")
    <script src="/js/visits.js"></script>
@endpush
