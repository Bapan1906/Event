<style>
   
   .selected {
    color: rgb(37, 150, 190) !important;
   }   
   
   
</style>

<ul class="sidebar-nav" id="sidebar-nav"> <!-- End Components Nav -->
    @if(request()->session()->get('role_id')=='a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id')=='a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id')=='8d04d6df-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id')=='8d04c145-586e-11ee-b0ba-505bc2e0fcfe') 

    <li class="nav-item" style="display:block;"> 
    @else   
    <li class="nav-item" style="display:none;">
    @endif

        <a class="nav-link collapsed" data-bs-target="#components-nav3" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-lines-fill"></i>
                <span>Dashboard Management </span>
                    <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="components-nav3" class="nav-content collapse {{ Route::is('user.list') || Route::is('user.add.index') ? 'show' : '' }}"
        data-bs-parent="#sidebar-nav">
            <li>
                <a href="javascript:void(0);">
                    <i class="bi bi-arrow-right-short"></i><span>Dashboard</span>
                </a>
            </li>

        </ul>

    </li>

    @if(request()->session()->get('role_id') == 'a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id') == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe')
    <li class="nav-item" style="display:none;">

    @elseif(request()->session()->get('role_id') == '8d04c145-586e-11ee-b0ba-505bc2e0fcfe')
    <li class="nav-item" style="display:block;">

    @else
    <li class="nav-item" style="display:block;">
    @endif

    <a class="nav-link collapsed {{ Route::is('user.list') || Route::is('user.add.index') || Route::is('customer.list.user') ? 'selected' : '' }}" data-bs-target="#components-nav4" data-bs-toggle="collapse" href="#">
        <i class="bi bi-person-lines-fill"></i><span>User Management </span><i class="bi bi-chevron-down ms-auto"></i>
    </a>

    <ul id="components-nav4" class="nav-content collapse {{ Route::is('user.list') || Route::is('user.add.index')||
        Route::is('customer.list.user') ? 'show' : '' }}" data-bs-parent="#sidebar-nav"> 
        <li @if(request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe') style="display:none;" @else style="display:block;"@endif> 
            <a href="{{
                route('user.list') }}"> <i class="bi bi-arrow-right-short"></i><span>Users</span>
            </a>
        </li>

        <li class="{{ request()->is('customer.list.user') ? 'active' : '' }}">
            <a href="{{ route('customer.list.user') }}">
                <i class="bi bi-arrow-right-short"></i><span>Customers</span>
            </a>
        </li>
    </ul>
</li> 

@if(request()->session()->get('role_id') == 'a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe' ||
request()->session()->get('role_id') == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id')
== '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
<li class="nav-item" style="display:none;">

@elseif(request()->session()->get('role_id') == '8d04c145-586e-11ee-b0ba-505bc2e0fcfe')
<li class="nav-item" style="display:block;">

@else

<li class="nav-item" style="display:block;">
@endif

<a class="nav-link collapsed {{ Route::is('subcompanies') ? 'selected' : '' }}" data-bs-target="#components-nav5" data-bs-toggle="collapse" href="#">
    <i class="bi bi-buildings"></i><span> Company Management </span><i class="bi bi-chevron-down ms-auto"></i>
</a>
<ul id="components-nav5" class="nav-content collapse {{ Route::is('subcompanies') || Route::is('subcompanies.create') || Route::is('subcompanies.edit') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
<li class="{{ Route::is('subcompanies') ? 'selected' : '' }}">
    <a href="{{ route('subcompanies') }}">
        <i class="bi bi-arrow-right-short"></i><span>Companies</span>
    </a>
</li>
</ul>
    </li>

    @if(request()->session()->get('role_id') == 'a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id') == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
    <li class="nav-item" style="display:none;">
        @else
    <li class="nav-item" style="display:block;">
        @endif

        <a class="nav-link collapsed {{ Route::is('property.list') || Route::is('property.add.index') ? 'selected' : '' }}" data-bs-target="#components-nav7" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-lines-fill"></i><span>Property Management </span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav7"
            class="nav-content collapse  {{ Route::is('property.list') || Route::is('property.add.index') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('property.list') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Properties</span>
                </a>
            </li>

        </ul>
    </li>


    @if(request()->session()->get('role_id') == 'a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id') == '92d4e506-586b-11ee-b0ba-505bc2e0fcfe')
    <li class="nav-item" style="display:block;">
        @else
    <li class="nav-item" style="display:none;">
        @endif
        <a class="nav-link collapsed {{ Route::is('landpurchases') ? 'selected' : '' }}" data-bs-target="#components-nav6" data-bs-toggle="collapse" href="#">
             <i class="bi bi-house-add"></i><span>Property Selling </span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav6" class="nav-content collapse  {{ Route::is('landpurchases') ? 'show' : '' }}"
            style="colour:red;" data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('landpurchases') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Purchases</span>
                </a>
            </li>

        </ul>
    </li>



    <li class="nav-item" style="display:block;">

        <a class="nav-link collapsed {{ Route::is('sale-a-property.prebooking-form') || Route::is('sale-a-property.prebooking-list') || Route::is('sale-a-property.prebooking-edit') || 
        Route::is('sale-a-property.prebooking-view') || 
        Route::is('sale-a-property.booking-view') || 
        Route::is('sale-a-property.booking-edit') ||
        Route::is('sale-a-property.booking-list') ? 'selected' : '' }}" data-bs-target="#components-nav9" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-lines-fill"></i><span>Property Booking</span><i
                class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav9"
            class="nav-content collapse  {{ Route::is('sale-a-property.prebooking-form') || Route::is('sale-a-property.prebooking-list') || Route::is('sale-a-property.prebooking-edit') || 
            Route::is('sale-a-property.prebooking-view') ||  
            Route::is('sale-a-property.booking-view') || 
            Route::is('sale-a-property.booking-edit') ||
            Route::is('sale-a-property.booking-list') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            
            @if(request()->session()->get('role_id') == '8d04c145-586e-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id') == '92d4e506-586b-11ee-b0ba-505bc2e0fcfe' || request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
                <li style="display:block;">
            @else
                <li style="display:none;">
            @endif
                <a href="{{ route('sale-a-property.prebooking-list') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Prebooking</span>
                </a>
            </li>
            

            <li>
                <a href="{{ route('sale-a-property.booking-list') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Booking</span>
                </a>
            </li>

        </ul>
    </li>

    @if(request()->session()->get('role_id') == 'a0a6ae76-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id') == 'a0a6ba27-586e-11ee-b0ba-505bc2e0fcfe' ||
    request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
    <li class="nav-item" style="display:none;">
        @else
    <li class="nav-item" style="display:block;">
        @endif

        <a class="nav-link collapsed {{ Route::is('sitesettings.index') || Route::is('agent.commission.list') ? 'selected' : '' }}" data-bs-target="#components-nav8" data-bs-toggle="collapse" href="#">
            <i class="bi bi-gear"></i><span>Settings </span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav8"
            class="nav-content collapse  {{ Route::is('sitesettings.index') ? 'show' : '' }} {{Route::is('agent.commission.list') ? 'show' : ''}}"
            style="colour:red;" data-bs-parent="#sidebar-nav">

            <!-- <ul id="components-nav7" class="nav-content collapse  @if(Route::is('sitesettings.index') || Route::is('agent.commission.list')) 'show' @else '' @endif" data-bs-parent="#sidebar-nav"> -->


            <li>
                <a href="{{ route('sitesettings.index') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Site Setting</span>
                </a>
            </li>
            <li>
                <a href="{{ route('agent.commission.list') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Agent Commision Setting</span>
                </a>
            </li>

        </ul>
    </li>


    </ul>

    </aside>