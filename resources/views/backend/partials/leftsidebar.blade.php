<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- SideMenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" key="t-menu">Menu</li>

                <li class="{{ request()->routeIs(['admin.dashboard']) ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="waves-effect">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="currentColor"
                            class="icon icon-tabler icons-tabler-filled icon-tabler-layout-dashboard">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M9 3a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2zm0 12a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-2a2 2 0 0 1 2 -2zm10 -4a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2zm0 -8a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-2a2 2 0 0 1 2 -2z" />
                        </svg>
                        <span key="t-file-manager">Dashboard</span>
                    </a>
                </li>

                <li class="menu-title" key="t-apps">Apps</li>

                <li class="{{ request()->routeIs(['admin.settings.warehouse.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="{{ route('admin.settings.warehouse.index') }}" class="waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                            class="icon icon-tabler icons-tabler-outline icon-tabler-building-warehouse">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 21v-13l9-4l9 4v13"/>
                            <path d="M13 13h4v8h-4z"/>
                            <path d="M7 13h4v8h-4z"/>
                        </svg>
                        <span key="t-warehouse">Warehouse</span>
                    </a>
                </li>

                <li
                    class="{{ request()->routeIs([ 'admin.deliver_boy.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="{{ route('admin.deliver_boy.index') }}" class=" waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-truck-loading"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M2 3h1a2 2 0 0 1 2 2v10a2 2 0 0 0 2 2h15"/><path d="M9 6m0 3a3 3 0 0 1 3 -3h4a3 3 0 0 1 3 3v2a3 3 0 0 1 -3 3h-4a3 3 0 0 1 -3 -3z"/><path d="M9 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M18 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/></svg>
                        <span key="t-invoices">Delivery Boy</span>
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs([ 'admin.category.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="{{ route('admin.category.index') }}" class=" waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-category"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/><path d="M4 14h6v6h-6z"/><path d="M17 17m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/></svg>
                        <span key="t-invoices">Category</span>
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs([ 'admin.sub_category.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="{{ route('admin.sub_category.index') }}" class=" waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-category-minus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4h6v6h-6zm10 0h6v6h-6zm-10 10h6v6h-6zm10 3h6"/></svg>
                        <span key="t-invoices">Sub-Category</span>
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs([ 'admin.product.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="{{ route('admin.product.index') }}" class=" waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-producthunt"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 16v-8h2.5a2.5 2.5 0 1 1 0 5h-2.5"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/></svg>
                        <span key="t-invoices">Product</span>
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs(patterns: [ 'admin.order.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="{{ route('admin.order.index') }}" class=" waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-producthunt"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 16v-8h2.5a2.5 2.5 0 1 1 0 5h-2.5"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/></svg>
                        <span key="t-invoices">Orders</span>
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs(patterns: [ 'admin.assign.order.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="{{ route('admin.assign.order.index') }}" class=" waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-brand-producthunt"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 16v-8h2.5a2.5 2.5 0 1 1 0 5h-2.5"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/></svg>
                        <span key="t-invoices">Assign Order</span>
                    </a>
                </li>
                <li
                    class="{{ request()->routeIs(['profile.setting', 'system.index', 'mail.setting', 'social.index', 'dynamic_page.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="javascript: void(0);" class="has-arrow waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-settings">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" />
                            <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                        </svg>
                        <span key="t-invoices">Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('profile.setting') }}"
                                class="{{ request()->routeIs(['profile.setting']) ? 'active' : '' }}"
                                key="t-invoice-list">Profile Settings</a>
                        </li>
                        <li>
                            <a href="{{ route('system.index') }}"
                                class="{{ request()->routeIs(['system.index']) ? 'active' : '' }}"
                                key="t-invoice-detail">System Settings</a>
                        </li>
                        <li>
                            <a href="{{ route('social.index') }}"
                                class="{{ request()->routeIs(['social.index']) ? 'active' : '' }}"
                                key="t-invoice-detail">Social Settings</a>
                        </li>
                        <li>
                            <a href="{{ route('dynamic_page.index') }}"
                                class="{{ request()->routeIs(['dynamic_page.*']) ? 'active' : '' }}"
                                key="t-invoice-detail">Dynamic Page</a>
                        </li>
                        <li>
                            <a href="{{ route('mail.setting') }}"
                                class="{{ request()->routeIs(['mail.setting']) ? 'active' : '' }}"
                                key="t-invoice-detail">Mail Settings</a>
                        </li>
                    </ul>
                </li>



                <li class="{{ request()->routeIs(['shifts.*','delivery_boy_shift.*']) ? 'mm-active sidebarParentActive' : '' }}">
                    <a href="javascript: void(0);" class="has-arrow waves-effect" style="color: #000">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-truck">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="7" cy="17" r="2" />
                            <circle cx="17" cy="17" r="2" />
                            <path d="M5 17h-2v-11a2 2 0 0 1 2 -2h11v9h4v4h-2" />
                            <path d="M13 5h6v5h-6z" />
                        </svg>
                        <span key="t-delivery-boy">Delivery Boy</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('admin.delivery_boy_shift.index') }}"
                               class="{{ request()->routeIs('delivery_boy_shift.index') ? 'active' : '' }}"
                               key="t-delivery-boy-list">Delivery Boy List</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.shifts.index') }}"
                               class="{{ request()->routeIs('shifts.*') ? 'active' : '' }}"
                               key="t-shifts">Shifts</a>
                        </li>
                        <!-- Add more sub-menu items here if needed -->
                    </ul>
                </li>


            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->
