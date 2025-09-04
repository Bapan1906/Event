
<ul class="sidebar-nav" id="sidebar-nav"> <!-- End Components Nav -->
    

    <li class="nav-item" style="display:block;">
        <a class="nav-link collapsed {{ Route::is('admin.dashboard') ? 'active' : '' }}"
            data-bs-target="#components-nav3" data-bs-toggle="collapse" href="#">
            <i class="bi bi-pc-display-horizontal"></i>
            <span>Dashboard Management</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="components-nav3"
            class="nav-content collapse {{ Route::is('admin.dashboard') || Route::is('user.add.index') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-arrow-right-short"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>

    </li>

   
    <li class="nav-item" style="display:block;">
       

        <a class="nav-link collapsed {{ Route::is('user.list') || Route::is('user.add.index') || Route::is('customer.list.user') ? 'active' : '' }}"
            data-bs-target="#components-nav4" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-lines-fill"></i><span>User Management</span><i
                class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="components-nav4"
            class="nav-content collapse {{ Route::is('user.list') || Route::is('user.add.index') || Route::is('customer.list.user') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li @if(request()->session()->get('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
                style="display:none;" @else style="display:block;" @endif>
                <a href="{{ route('user.list') }}" class="{{ Route::is('user.list') ? 'active' : '' }}">
                    <i class="bi bi-arrow-right-short"></i><span>Users</span>
                </a>
            </li>

            <li class="{{ request()->is('customer.list.user') ? 'active' : '' }}">
                <a href="{{ route('customer.list.user') }}"
                    class="{{ Route::is('customer.list.user') ? 'active' : '' }}">
                    <i class="bi bi-arrow-right-short"></i><span>Customers</span>
                </a>
            </li>
        </ul>

    </li>

    <li class="nav-item" style="display:block;">
        <a class="nav-link collapsed {{ Route::is('sitesettings.index') || Route::is('agent.commission.list') ? 'active' : '' }}"
    data-bs-target="#components-nav8" data-bs-toggle="collapse" href="#">
    <i class="bi bi-gear"></i><span>Settings</span><i class="bi bi-chevron-down ms-auto"></i>
</a>

<ul id="components-nav8"
    class="nav-content collapse  {{ Route::is('sitesettings.index') ? 'show' : '' }} {{ Route::is('agent.commission.list') ? 'show' : '' }}"
    style="color: red;" data-bs-parent="#sidebar-nav">

    <li>
        <a href="{{ route('sitesettings.index') }}" class="{{ Route::is('sitesettings.index') ? 'active' : '' }}">
            <i class="bi bi-arrow-right-short"></i><span>Site Setting</span>
        </a>
    </li>
   

</ul>

    </li>




    <li class="nav-item" style="display:block;">
        
        <a class="nav-link collapsed {{ Route::is('import.form') ? 'active' : ''}} " href="{{ route('import.form') }}">
            <i class="bi bi-file-earmark-arrow-down-fill"></i><span>Import Excel </span>

        </a>
    </li>
    <li class="nav-item" style="display:block;">
       
        <a class="nav-link collapsed {{ Route::is('admin.qr') ? 'active' : ''}} " href="{{ route('admin.qr') }}">
            <i class="bi bi-qr-code"></i><span>Generate QR-code</span>

        </a>
    </li>

    <li class="nav-item" style="display:block;">
       

        <a class="nav-link collapsed" data-bs-target="#components-nav6" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-lines-fill"></i><span>Facilited Items Management</span><i
                class="bi bi-chevron-down ms-auto"></i>
        </a>

        <ul id="components-nav6" class="nav-content collapse {{ Route::is('facilited_items.create') || Route::is('facilited_items.index')|| Route::is('event.facilited_items.index') || Route::is('user.facilited_items.index') ? 'show' : ''}}" data-bs-parent="#sidebar-nav">

            <li class="nav-item" style="display:block;">
       
                <a class="nav-link collapsed {{ Route::is('facilited_items.index') ? 'active' : ''}}" href="{{ route('facilited_items.index') }}">
                    <i class="bi bi-clipboard-check"></i><span>Facilited Items</span>
                </a>
            </li>
            

            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('event.facilited_items.index') ? 'active' : ''}}" href="{{ route('event.facilited_items.index') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Events To Facility</span>
                </a>
            </li>

            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('user.facilited_items.index') ? 'active' : ''}}" href="{{ route('user.facilited_items.index') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Facility User Map</span>
                </a>
            </li>
        </ul>

    </li>

    

    <li class="nav-item" style="display:block;">
       
        <a class="nav-link collapsed {{ Route::is('event.index') ? 'active' : ''}}" href="{{ route('event.index') }}">
            <i class="bi bi-clipboard-check"></i><span>Event Management</span>
        </a>
    </li>

    <li class="nav-item" style="display:block;">
       
        <a class="nav-link collapsed {{ Route::is('email.emailShow.index') ? 'active' : ''}}" href="{{ route('email.emailShow.index') }}">
            <i class="bi bi-clipboard-check"></i><span>Email Management</span>
        </a>
    </li>

</ul>

</aside>