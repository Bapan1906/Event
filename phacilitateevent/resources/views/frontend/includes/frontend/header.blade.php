<div class="grad__bg"></div>
<header id="banner">
    <div class="top__head">
        <div class="container __middle__align logoarea">
            <a href="javascript:void(0)" class="sidetogglebtn">
                <img src="{{asset('assets/images/toggle.png') }}" alt="menu-icon">
            </a>
            <a href="{{ url('/') }}">
            <img src="{{ asset('storage/uploads/logo.png') }}" width="50" alt="logo" />
</a>
        </div>
    </div>
    <div class="down__head">
        <div class="container">
            <div class="nav_part">
                <!-- <button type="button" class="closebtn">×</button> -->
                <ul>
                    <li>
                        <a href="{{ url('/') }}">
                            HOME
                        </a>
                    </li>
                    
                    <li>
                        <a href="{{ route('static.contact') }}">
                            CONTACT
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</header>
