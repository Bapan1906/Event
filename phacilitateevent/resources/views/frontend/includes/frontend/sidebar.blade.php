<div class="bodyLeftPanel">
    <nav>
        <ul class="nav nav-list">
            <li><a href="{{ route('index') }}" class="{{ Route::is('index') ? 'active' : '' }}"><i
                        class="fa fa-tachometer"></i> Dashboard</a></li>
            {{-- last(request()->segments()) --}}
            <li>
                <a class="accordion-heading" data-toggle="collapse" data-target="#submenu010"
                    @if (Route::is('product') != 'product') onclick="window.location='{{ route('product') }}'" @endif>
                    <span class="nav-header-primary"><i class="fa fa-calendar"></i> Product</span>
                </a>
                <ul class="nav nav-list collapse {{ Route::is('product') ? 'show' : '' }}" id="submenu010">
                    {{-- <li><a href="javascript:void(0)">Accessories</a></li> --}}

                    @foreach ($productCat as $key => $cat)
                        @if (count($cat->getSubcat))
                            <li>
                                <a class="accordion-heading2" data-toggle="collapse"
                                    data-target="#submenu{{ $key + 10 }}"
                                    @if (last(request()->segments()) != $cat->slug) onclick="window.location='{{ route('product', $cat->slug) }}'" @endif>
                                    <span class="nav-header-primary">{{ $cat->name }}</span>
                                </a>
                                <ul class="nav nav-list collapse{{ last(request()->segments()) == $cat->slug ? ' show' : '' }}"
                                    id="submenu{{ $key + 10 }}">
                                    @foreach ($cat->getSubcat as $subcat)
                                        <li><a href="{{ route('product', $subcat->slug) }}">{{ $subcat->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li><a href="{{ route('product', $cat->slug) }}">{{ $cat->name }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </li>
            <li>
                <a class="accordion-heading" data-toggle="collapse" data-target="#submenu5">
                    <span class="nav-header-primary"><i class="fa fa-paperclip"></i> Accessories</span>
                </a>
                <ul class="nav nav-list collapse {{ Request::segment(1) == 'content' && Request::segment(2) == 'accessories' ? 'show' : '' }}"
                    id="submenu5">
                    @foreach ($accessoriesMenu as $menu)
                        <li><a href="{{ route('content', [$menu->menu, $menu->slug]) }}">{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li>
                <a class="accordion-heading" data-toggle="collapse" data-target="#submenu2">
                    <span class="nav-header-primary"><i class="fa fa-list-alt"></i> Services</span>
                </a>
                <ul class="nav nav-list collapse {{ Request::segment(2) == 'services' ? 'show' : '' }}" id="submenu2">
                    @foreach ($servicesMenu as $menu)
                        <li><a href="{{ route('content', [$menu->menu, $menu->slug]) }}">{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li>
                <a class="accordion-heading" data-toggle="collapse" data-target="#submenu3">
                    <span class="nav-header-primary"><i class="fa fa-cog"></i> Technical Resources</span>
                </a>
                <ul class="nav nav-list collapse {{ Request::segment(2) == 'technical-resources' ? 'show' : '' }}"
                    id="submenu3">
                    @foreach ($technicalMenu as $menu)
                        <li><a href="{{ route('content', [$menu->menu, $menu->slug]) }}">{{ $menu->name }}</a></li>
                    @endforeach
                </ul>
            </li>
            <li>
                <a class="accordion-heading {{ Route::is(['contact.us', 'about.us', 'product.material.development']) ? 'active' : '' }} "
                    data-toggle="collapse" data-target="#submenu4">
                    <span class="nav-header-primary"><i class="fa fa-handshake-o"></i> Support</span>
                </a>
                <ul class="nav nav-list collapse" id="submenu4">
                    <li><a href="{{ route('about.us') }}">About Us</a></li>
                    <li><a href="{{ route('contact.us') }}">Contact Us</a></li>
                    <li><a href="{{ route('product.material.development') }}">Product and Material Development</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <p class="copyright">&copy; 2022 sankalpcorporation.com. </p>
</div>
