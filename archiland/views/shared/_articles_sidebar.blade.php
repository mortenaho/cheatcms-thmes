<?php

?>

<div id="sidebar" class="col-md-3">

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
