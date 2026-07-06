<ul class="nv-nav__list">
    @foreach(($menus ?? collect())->where('parent', 0) as $item)
        @include('home::shared.nav_menu_item', ['item' => $item, 'menus' => $menus ?? collect()])
    @endforeach
</ul>
