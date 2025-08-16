@props(['navItems' => []])

<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" key="t-menu">Menu</li>
                @foreach ($navItems as $item)
                    <li>
                        <a href="{{ $item['url'] }}" class="waves-effect">
                            @if(isset($item['icon']))
                                <i class="{{ $item['icon'] }}"></i>
                            @endif
                            <span key="{{ $item['key'] ?? '' }}">{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
