@php
    $children = $menus->where('parent', (int) $item->id);
    $href = $item->link_address ?? '#';

    if ($href !== '#' && ! preg_match('#^https?://#i', $href) && ! preg_match('#^/(fa|en|ar)(/|$)#', $href)) {
        $href = '/'.($locale ?? app()->getLocale()).'/'.ltrim($href, '/');
    }

    $link = ltrim($href, '/');
    $isActive = $link !== '' && str_starts_with(request()->path(), $link);
@endphp

<li class="nv-nav__item {{ $children->isNotEmpty() ? 'nv-nav__item--has-child' : '' }}{{ $isActive ? ' is-active' : '' }}">
    <a href="{{ $href }}">{{ $item->title }}</a>
    @if($children->isNotEmpty())
        <ul class="nv-nav__sub">
            @foreach($children as $child)
                @include('home::shared.nav_menu_item', ['item' => $child, 'menus' => $menus])
            @endforeach
        </ul>
    @endif
</li>
