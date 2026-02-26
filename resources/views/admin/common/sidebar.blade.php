<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('super-admin.index') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ getSetting('app-favicon') != null ? asset(getSetting('app-favicon')->value) : '' }}"
                alt="Logo" height="60">
        </div>
        @if (getSetting('app-name')->value != '')
            <div class="sidebar-brand-text mx-3">{{ getSetting('app-name')->value }}</div>
        @endif
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.index') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading"> Management </div>

    <!-- Nav Item  -->
    {{-- @can('client-list')
        <li class="nav-item {{ request()->routeIs('super-admin.clients') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('super-admin.clients') }}">
                <i class="fas fa-solid fa-users"></i>
                <span>Clients</span>
            </a>
        </li>
    @endcan --}}
    {{-- @can('category-list')
        <li
            class="nav-item {{ request()->routeIs('super-admin.template') || request()->routeIs('super-admin.categories') ? 'active' : '' }}">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#templteDropDown"
                aria-expanded="true" aria-controls="templteDropDown">
                <i class="fa-solid fa-grid-2 pr-2"></i>
                <span>Template</span>
            </a>
            <div id="templteDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Template Settings</h6>
                    <a class="collapse-item" href="{{ route('super-admin.template') }}">View Template</a>
                    <a class="collapse-item" href="{{ route('super-admin.categories') }}">Categories</a>
                </div>
            </div>
        </li>
    @endcan --}}
    @can('category-list')
        <li
            class="nav-item {{ request()->routeIs('super-admin.template') || request()->routeIs('super-admin.categories') ? 'active' : '' }}">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#templteDropDown"
                aria-expanded="true" aria-controls="templteDropDown">
                <i class="fa-solid fa-grid-2 pr-2"></i>
                <span>Template</span>
            </a>
            <div id="templteDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Template Settings</h6>
                    <a class="collapse-item" href="{{ route('super-admin.categories') }}">Categories</a>
                    {{-- <a class="collapse-item" href="{{ route('super-admin.template', 'my') }}">My Templates</a> --}}
                    <a class="collapse-item" href="{{ route('super-admin.template', 'spacial') }}">PS Templates</a>
                </div>
            </div>
        </li>
    @endcan
    {{-- @can('proposal-list')
        <li class="nav-item {{ request()->routeIs('users.proposals') ? 'active' : '' }}">
            <a class="nav-link position-relative" href="#" data-toggle="collapse" data-target="#proposalManage"
                aria-expanded="false" aria-controls="proposalManage">
                <i class="fa-solid fa-folder-open pr-2"></i>
                <span>Proposal</span>
                @if (getProposalCount() > 0)
                    <span class="position-absolute top-50 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ getProposalCount() }}
                    </span>
                @endif
            </a>
            <div id="proposalManage" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Proposal Management</h6>
                    <a class="collapse-item" href="{{ route('super-admin.proposals.inbox') }}">
                        <i class="fa-solid fa-inbox-in pr-2"></i>
                        <span>Inbox</span>
                        @if (getProposalCount('inbox') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('inbox') }}
                            </span>
                        @endif
                    </a>
                    <a class="collapse-item" href="{{ route('super-admin.proposals.send') }}">
                        <i class="fa-solid fa-inbox-out pr-2"></i>
                        <span>Send</span>
                        @if (getProposalCount('send') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('send') }}
                            </span>
                        @endif
                    </a>
                    <a class="collapse-item" href="{{ route('super-admin.proposals.manage') }}">
                        <i class="fa-solid fa-list-check pr-2"></i>
                        <span>Managing</span>
                        @if (getProposalCount('manage') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('manage') }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </li>
    @endcan --}}
    {{-- @can('proposal-list')
        <li class="nav-item {{ request()->routeIs('super-admin.proposals') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('super-admin.proposals') }}">
                <i class="fas fa-solid fa-file"></i>
                <span>Proposals</span>
                @if (getProposalCount() > 0)
                    <span class="position-absolute top-50 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ getProposalCount() }}
                    </span>
                @endif
            </a>
        </li>
    @endcan --}}

    <!-- Divider -->
    <hr class="sidebar-divider">

    @hasrole('Admin')
        <!-- Heading -->
        <div class="sidebar-heading"> Admin Section </div>
        <!-- Nav Item - Pages Collapse Menu -->
        @can('plan-list')
            <li class="nav-item {{ request()->routeIs('super-admin.plans') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('super-admin.plans') }}">
                    <i class="fa-solid fa-bars"></i>
                    <span>Plans</span>
                </a>
            </li>
        @endcan
        @can('order-list')
            <li class="nav-item {{ request()->routeIs('super-admin.orders') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('super-admin.orders') }}">
                    <i class="fa-brands fa-first-order"></i>
                    <span>Order's</span>
                </a>
            </li>
        @endcan
        @can('subscribe-list')
            <li class="nav-item {{ request()->routeIs('super-admin.subscribes') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('super-admin.subscribes') }}">
                    <i class="fa-solid fa-bell"></i>
                    <span>Subscribers</span>
                </a>
            </li>
        @endcan
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#trafficMenu"
                aria-expanded="true" aria-controls="trafficMenu">
                <i class="fas fa-fw fa-folder"></i>
                <span>Traffic</span>
            </a>
            <div id="trafficMenu" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Traffic View</h6>
                    <a class="collapse-item" href="{{ route('super-admin.traffic.visitor') }}">Visitor</a>
                    <a class="collapse-item" href="{{ route('super-admin.traffic.user') }}">Register User Login</a>
                </div>
            </div>
        </li>
        {{-- @can('request-list')
            <li class="nav-item {{ request()->routeIs('super-admin.requests') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('super-admin.requests') }}">
                    <i class="fa-solid fa-bell fa-shake"></i>
                    <span>Request's</span>
                    <span class="position-absolute top-50 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ requestPendingCount() }}
                    </span>
                </a>
            </li>
        @endcan --}}

        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#taTpDropDown"
                aria-expanded="true" aria-controls="taTpDropDown">
                <i class="fas fa-user-alt"></i>
                <span>User Management</span>
            </a>
            <div id="taTpDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">User Management</h6>
                    <a class="collapse-item" href="{{ route('super-admin.users') }}">List</a>
                    <a class="collapse-item" href="{{ route('super-admin.create') }}">Add New</a>
                    <a class="collapse-item" href="{{ route('super-admin.import') }}">Import Data</a>
                </div>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                aria-expanded="true" aria-controls="collapsePages">
                <i class="fas fa-fw fa-folder"></i>
                <span>Masters</span>
            </a>
            <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Role & Permissions</h6>
                    <a class="collapse-item" href="{{ route('super-admin.roles.index') }}">Roles</a>
                    <a class="collapse-item" href="{{ route('super-admin.permissions.index') }}">Permissions</a>
                </div>
            </div>
        </li>
        <hr class="sidebar-divider d-none d-md-block">
        @can('page-control')
            <div class="sidebar-heading"> Frontend Section </div>
        @endcan
        @can('page-control')
            <li class="nav-item {{ request()->routeIs('super-admin.page*') ? 'active' : '' }}">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#frontendDropDown"
                    aria-expanded="true" aria-controls="frontendDropDown">
                    <i class="fas fa-list pr-1"></i>
                    <span>Pages</span>
                </a>
                <div id="frontendDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Page Management</h6>
                        @foreach (getPages() as $page)
                            <a class="collapse-item" href="{{ route('super-admin.page', $page->slug) }}">{{ $page->title }}
                                Page</a>
                        @endforeach
                        {{-- <a class="collapse-item" href="{{ route('super-admin.create') }}">Add New</a>
                    <a class="collapse-item" href="{{ route('super-admin.import') }}">Import Data</a> --}}
                    </div>
                </div>
            </li>
        @endcan
        @can('organisation-list')
            <li class="nav-item {{ request()->routeIs('super-admin.organisations') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('super-admin.organisations') }}">
                    <i class="fa-solid fa-building"></i>
                    <span>Organisation</span>
                </a>
            </li>
        @endcan
        {{-- @can('work-list') --}}
            <li class="nav-item {{ request()->routeIs('super-admin.home.works') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('super-admin.home.works') }}">
                    <i class="fa-solid fa-cogs"></i>
                    <span>Home Feature Work</span>
                </a>
            </li>
        {{-- @endcan --}}
        @can('work-list')
            <li class="nav-item {{ request()->routeIs('super-admin.works') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('super-admin.works') }}">
                    <i class="fa-solid fa-cogs"></i>
                    <span>How it Work</span>
                </a>
            </li>
        @endcan

        @can('resource-category-list')
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#resourcetaTpDropDown"
                    aria-expanded="true" aria-controls="resourcetaTpDropDown">
                    <i class="fas fa-file-alt"></i>
                    <span>Resource</span>
                </a>
                <div id="resourcetaTpDropDown" class="collapse" aria-labelledby="headingTwo"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Resource</h6>
                        <a class="collapse-item" href="{{ route('super-admin.resource.categories') }}">Resource Category</a>
                        <a class="collapse-item" href="{{ route('super-admin.resources') }}">Resource</a>
                        <!-- <a class="collapse-item" href="{{ route('super-admin.create') }}">Add New</a> -->
                        <!-- <a class="collapse-item" href="{{ route('super-admin.import') }}">Import Data</a> -->
                    </div>
                </div>
            </li>
        @endcan

        @can('blog-category-list')
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#blogtaTpDropDown"
                    aria-expanded="true" aria-controls="blogtaTpDropDown">
                    <i class="fas fa-blog"></i>
                    <span>Blog</span>
                </a>
                <div id="blogtaTpDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Blog</h6>
                        <a class="collapse-item" href="{{ route('super-admin.blog.categories') }}">Blog Category</a>
                        <a class="collapse-item" href="{{ route('super-admin.blogs') }}">BLog</a>
                        <!-- <a class="collapse-item" href="{{ route('super-admin.create') }}">Add New</a> -->
                        <!-- <a class="collapse-item" href="{{ route('super-admin.import') }}">Import Data</a> -->
                    </div>
                </div>
            </li>
        @endcan
    @endhasrole

    @can('faq-list')
        <li class="nav-item {{ request()->routeIs('super-admin.faqs') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('super-admin.faqs') }}">
                <i class="fa-solid fa-circle-question"></i>
                <span>Faq</span>
            </a>
        </li>
    @endcan

    @can('contact-list')
        <li class="nav-item {{ request()->routeIs('super-admin.contacts') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('super-admin.contacts') }}">
                <i class="fa-solid fa-envelope"></i>
                <span>Contact</span>
            </a>
        </li>
    @endcan
    @can('demo-request-list')
        <li class="nav-item {{ request()->routeIs('super-admin.demo-requests') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('super-admin.demo-requests') }}">
                <i class="fa-solid fa-file-signature"></i>
                <span>Demo Requests</span>
            </a>
        </li>
    @endcan
    @can('plan-request-list')
        <li class="nav-item {{ request()->routeIs('super-admin.plan-requests') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('super-admin.plan-requests') }}">
                <i class="fa-solid fa-file-signature"></i>
                <span>Plan Requests</span>
            </a>
        </li>
    @endcan
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>
    <!-- Sidebar Toggler (Sidebar) -->
    {{-- <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div> --}}


</ul>
