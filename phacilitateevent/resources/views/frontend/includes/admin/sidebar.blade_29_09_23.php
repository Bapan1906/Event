<ul class="sidebar-nav" id="sidebar-nav">

   
    <!-- End Components Nav -->

    <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav4" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-lines-fill"></i><span>User Management </span><i
                class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav4"
            class="nav-content collapse  {{ Route::is('user.list') || Route::is('user.add.index') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('user.list') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Users</span>
                </a>
            </li>
           
        </ul>
    </li>
	
	 <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav4" data-bs-toggle="collapse" href="#">
            <i class="bi bi-buildings"></i><span> Sub Company </span><i
                class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav4"
            class="nav-content collapse  {{ Route::is('user.list') || Route::is('user.add.index') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('subcompanies') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Sub-Companies</span>
                </a>
            </li>
           
        </ul>
    </li>
    
    <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
            <i class="bi bi-house-add"></i><span>Land Purchase Management  </span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav1" class="nav-content collapse  {{ Route::is('landpurchases') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('landpurchases') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Purchases</span>
                </a>												
            </li>

        </ul>
    </li>
    
     <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav1" data-bs-toggle="collapse" href="#">
            <i class="bi bi-gear"></i><span>Settings </span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav1" class="nav-content collapse  {{ Route::is('sitesettings.index') ? 'show' : '' }}"
            data-bs-parent="#sidebar-nav">
            <li>
                <a href="{{ route('sitesettings.index') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Site Setting</span>
                </a>
				<a href="{{ route('agent.commission.list') }}">
                    <i class="bi bi-arrow-right-short"></i><span>Agent Commision Setting</span>
                </a>												
            </li>

        </ul>
    </li>

    

    
</ul>

</aside>
