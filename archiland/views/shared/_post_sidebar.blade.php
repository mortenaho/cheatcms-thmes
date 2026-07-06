<?php
$posts = post_get::get_last_post(10);
?>

<div id="sidebar" class="col-md-3">
    <div class="widget widget-post">
        <h4>{{trans("home.recent_posts")}}</h4>
        <div class="small-border"></div>
        <ul>
            @foreach($posts as $item)
                <li>
                    <a href="/{{$locale}}{{$item->link_address}}">{{$item->title}}</a>
                </li>
            @endforeach


        </ul>
    </div>


    <div class="widget widget_tags">
        <h4>{{trans("home.groups")}}</h4>
        <div class="small-border"></div>
        <ul>
            @foreach($categories as $item)
                <li><a href="/{{$locale}}/category/{{$item->id}}/{{$item->url_slug}}">{{$item->title}}</a></li>
            @endforeach

        </ul>
    </div>

</div>
