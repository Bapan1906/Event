
<ul class="sidebar-nav" id="sidebar-nav">
    @if(session('role_id') == 1 || (session('event_id') > 0 && session('role_id') > 1))
        <!-- Dashboard Management -->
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

        <!-- Role Management -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('role.list') || Route::is('role.add') ? 'active' : '' }}"
                data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-lines-fill"></i><span>Role Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav2"
                class="nav-content collapse {{ Route::is('role.list') || Route::is('role.add') ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li class="{{ request()->is('role.list') ? 'active' : '' }}">
                    <a href="{{ route('role.list') }}"
                        class="{{ Route::is('role.list') ? 'active' : '' }}">
                        <i class="bi bi-arrow-right-short"></i><span>Roles</span>
                    </a>
                </li>
            </ul>
        </li>

        @if(session('role_id') == 1)
            <!-- Category Management -->
            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('category.list') || Route::is('category.add') ? 'active' : '' }}"
                    data-bs-target="#components-nav7" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-person-lines-fill"></i><span>Category Management</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="components-nav7"
                    class="nav-content collapse {{ Route::is('category.list') || Route::is('category.add') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li class="{{ request()->is('category.list') ? 'active' : '' }}">
                        <a href="{{ route('category.list') }}"
                            class="{{ Route::is('category.list') ? 'active' : '' }}">
                            <i class="bi bi-arrow-right-short"></i><span>Categories</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

            <!-- User Management -->
            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('user.list') || Route::is('user.add.index') || Route::is('customer.list.user') ? 'active' : '' }}"
                    data-bs-target="#components-nav4" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-person-lines-fill"></i><span>User Management</span><i
                        class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="components-nav4"
                    class="nav-content collapse {{ Route::is('user.list') || Route::is('user.add.index') || Route::is('customer.list.user') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li @if(session('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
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

        @if(session('role_id') == 1)
            <!-- Settings -->
            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('sitesettings.index') || Route::is('agent.commission.list') ? 'active' : '' }}"
                    data-bs-target="#components-nav8" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-gear"></i><span>Settings</span><i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="components-nav8"
                    class="nav-content collapse {{ Route::is('sitesettings.index') || Route::is('agent.commission.list') ? 'show' : '' }}"
                    data-bs-parent="#sidebar-nav">
                    <li>
                        <a href="{{ route('sitesettings.index') }}" class="{{ Route::is('sitesettings.index') ? 'active' : '' }}">
                            <i class="bi bi-arrow-right-short"></i><span>Site Setting</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        

        <!-- Import Excel -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('import.form') ? 'active' : ''}}" href="{{ route('import.form') }}">
                <i class="bi bi-file-earmark-arrow-down-fill"></i><span>Import Excel</span>
            </a>
        </li>

        <!-- Generate QR-code -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('admin.qr') ? 'active' : ''}}" href="{{ route('admin.qr') }}">
                <i class="bi bi-qr-code"></i><span>Generate QR-code</span>
            </a>
        </li>

        <!-- Facilitated Items Management -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('facilited_items.create') || Route::is('facilited_items.index') || Route::is('event.facilited_items.index') || Route::is('user.facilited_items.index') ? 'active' : '' }}"
                data-bs-target="#components-nav6" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-lines-fill"></i><span>Facilitated Items Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav6"
                class="nav-content collapse {{ Route::is('facilited_items.create') || Route::is('facilited_items.index') || Route::is('event.facilited_items.index') || Route::is('user.facilited_items.index') ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li class="nav-item" style="display:block;">
                    <a class="nav-link collapsed {{ Route::is('facilited_items.index') ? 'active' : ''}}"
                        href="{{ route('facilited_items.index') }}">
                        <i class="bi bi-clipboard-check"></i><span>Facilitated Items</span>
                    </a>
                </li>
                <li class="nav-item" style="display:block;">
                    <a class="nav-link collapsed {{ Route::is('user.facilited_items.index') ? 'active' : ''}}"
                        href="{{ route('user.facilited_items.index') }}">
                        <i class="bi bi-arrow-right-short"></i><span>Facility User Map</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Event Management -->
        @if(session('role_id') == 1)
            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('event.index') ? 'active' : ''}}" href="{{ route('event.index') }}">
                    <i class="bi bi-clipboard-check"></i><span>Event Management</span>
                </a>
            </li>
        @endif

        <!-- Admin Section. -->
        @if(session('event_id') > 0 && session('role_id') > 1)
            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('event.detaills') ? 'active' : '' }}" 
                href="{{ route('event.detaills', ['event_id' => session('event_id')]) }}">
                    <i class="bi bi-clipboard-check"></i><span>Event Detaills</span>
                </a>
            </li>
        @endif

        <!-- Email Management -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('email.emailShow.index') ? 'active' : ''}}"
                href="{{ route('email.emailShow.index') }}">
                <i class="bi bi-clipboard-check"></i><span>Email Management</span>
            </a>
        </li>

        <!-- Template Management -->
        @if(session('role_id') == 1)
            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('template.list') ? 'active' : ''}}"
                    href="{{ route('template.list') }}">
                    <i class="bi bi-clipboard-check"></i><span>Template Management</span>
                </a>
            </li>
        @endif

        <!-- Admin section -->
        <!-- Template Management -->
        @php
            $templateId = \App\Models\Template::where('event_id', session('event_id'))->value('id');
        @endphp

        @if($templateId)
            <li class="nav-item" style="display:block;">
                <a class="nav-link collapsed {{ Route::is('template.detaills') ? 'active' : ''}}"
                    href="{{ route('template.detaills', ['id' => $templateId]) }}">
                    <i class="bi bi-clipboard-check"></i><span>Template Detaills</span>
                </a>
            </li>
        @endif
       
    
        <!-- Attendance -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('admin.attendance.viewAll') ? 'active' : ''}}"
                href="{{ route('admin.attendance.viewAll', ['verified' => 1]) }}">
                <i class="bi bi-clipboard-check"></i><span>Attendance</span>
            </a>
        </li>

        <!-- Certificate Management -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('certificate.list') || Route::is('certificate.add') ? 'active' : '' }}"
                data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-lines-fill"></i><span>Certificate Management</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav2"
                class="nav-content collapse {{ Route::is('certificate.list') || Route::is('certificate.add') ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li class="{{ request()->is('certificate.list') ? 'active' : '' }}">
                    <a href="{{ route('certificate.list') }}"
                        class="{{ Route::is('certificate.list') ? 'active' : '' }}">
                        <i class="bi bi-arrow-right-short"></i><span>Certificates</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Questions -->
        <li class="nav-item" style="display:block;">
            <a class="nav-link collapsed {{ Route::is('dashboard.questions') || Route::is('dashboard.list.questions') || Route::is('dashboard.question.set') || Route::is('dashboard.setting') ? 'active' : '' }}"
                data-bs-target="#components-nav5" data-bs-toggle="collapse" href="#">
                <i class="bi bi-person-lines-fill"></i><span>Questions</span><i
                    class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="components-nav5"
                class="nav-content collapse {{ Route::is('dashboard.list.questions') || Route::is('dashboard.questions') || Route::is('dashboard.question.set') || Route::is('dashboard.setting') ? 'show' : '' }}"
                data-bs-parent="#sidebar-nav">
                <li @if(session('role_id') == '8d04d6df-586e-11ee-b0ba-505bc2e0fcfe')
                    style="display:none;" @else style="display:block;" @endif>
                    <a href="{{ route('dashboard.questions') }}" class="{{ Route::is('dashboard.questions') ? 'active' : '' }}">
                        <i class="bi bi-arrow-right-short"></i><span>Add Questions</span>
                    </a>
                </li>
                <li class="{{ request()->is('dashboard.list.questions') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.list.questions') }}"
                        class="{{ Route::is('dashboard.list.questions') ? 'active' : '' }}">
                        <i class="bi bi-arrow-right-short"></i><span>List Questions</span>
                    </a>
                </li>
                <li class="{{ request()->is('dashboard.question.set') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.question.set') }}"
                        class="{{ Route::is('dashboard.question.set') ? 'active' : '' }}">
                        <i class="bi bi-arrow-right-short"></i><span>Question Set</span>
                    </a>
                </li>

               

                <li class="{{ request()->is('dashboard.quiz.attendance') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.quiz.attendance') }}"
                        class="{{ Route::is('dashboard.quiz.attendance') ? 'active' : '' }}">
                        <i class="bi bi-arrow-right-short"></i><span>Customer Attendance</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif


    
</ul>
</aside>