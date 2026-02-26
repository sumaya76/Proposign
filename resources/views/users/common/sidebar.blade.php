<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('users.index') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ getSetting('app-favicon') != null ? asset(getSetting('app-favicon')->value) : '' }}" alt="Logo" height="60">
        </div>
        @if (getSetting('app-name')->value != '')
            <div class="sidebar-brand-text mx-3">{{ getSetting('app-name')->value }}</div>
        @endif
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('users.index') }}">
            <i class="fas fa-fw fa-tachometer-alt pr-1"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">
    <!-- Heading -->
    <div class="sidebar-heading"> Management </div>

    <!-- Nav Item  -->
    @can('client-list')
        <li class="nav-item {{ request()->routeIs('users.clients') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('users.clients') }}">
                <i class="fas fa-solid fa-users pr-2"></i>
                <span>Clients</span>
            </a>
        </li>
    @endcan
    @can('team-view')
        @php
            $active = request()->routeIs('users.teams') || request()->routeIs('users.teams.request') || request()->routeIs('users.registration.requests') ? true : false;
        @endphp
        <li class="nav-item {{ $active ? 'active' : '' }}">
            <a class="nav-link position-relative {{ $active ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#teamDropDown"
                aria-expanded="{{ $active ? 'true' : 'false' }}" aria-controls="teamDropDown">
                <i class="fa-solid fa-screen-users pr-2"></i>
                <span>Teams Management</span>
                @if (getTeamRequestCount() > 0)
                    <span class="badge bg-danger position-absolute top-0 end-0">
                        {{ getTeamRequestCount() }}
                    </span>
                @endif
            </a>
            <div id="teamDropDown" class="mt-2 collapse {{ $active ? 'show' : '' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Team ///</h6>
                    <a class="collapse-item {{ request()->routeIs('users.teams') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.teams') }}">Teams</a>
                    <a class="collapse-item {{ request()->routeIs('users.teams.request') ? 'active bg-primary text-white' : '' }} d-flex justify-content-between align-items-center" href="{{ route('users.teams.request') }}">
                        Request
                        @if (getTeamRequestCount() > 0)
                            <span class="badge bg-danger">
                                {{ getTeamRequestCount() }}
                            </span>
                        @endif
                    </a>
                    <a class="collapse-item {{ request()->routeIs('users.registration.requests') ? 'active bg-primary text-white' : '' }} d-flex justify-content-between align-items-center" href="{{ route('users.registration.requests') }}">
                        Registration Requests
                    </a>
                </div>
            </div>
        </li>
        {{-- <li class="nav-item {{ request()->routeIs('users.teams') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('users.teams') }}">
                <i class="fa-solid fa-screen-users pr-2"></i>
                <span>Teams</span>
            </a>
        </li> --}}
    @endcan
    @hasrole('User')
    @canany('category-list')
        @php
            $active = request()->routeIs('users.categories') || request()->is('users/templates/my') || request()->is('users/templates/spacial') ? true : false;
        @endphp
        <li class="nav-item {{ $active ? 'active' : '' }}">
            <a class="nav-link {{ $active ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#templteDropDown"
                aria-expanded="{{ $active ? 'true' : 'false' }}" aria-controls="templteDropDown">
                <i class="fa-solid fa-grid-2 pr-2"></i>
                <span>Templates</span>
            </a>
            <div id="templteDropDown" class="mt-2 collapse {{ $active ? 'show' : '' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Template Settings</h6>
                    @can('category-list')
                    <a class="collapse-item {{ request()->routeIs('users.categories') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.categories') }}">Categories</a>
                    @endcan
                    <a class="collapse-item {{ request()->is('users/templates/my') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.template', 'my') }}">My Templates</a>
                    <a class="collapse-item {{ request()->is('users/templates/spacial') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.template', 'spacial') }}">PS Templates</a>
                </div>
            </div>
        </li>
    @endcanany
    @endhasrole
    @can('proposal-list')
        @php
            $active = request()->routeIs('users.proposals.inbox') || request()->routeIs('users.proposals.send') || request()->routeIs('users.proposals.signed') || request()->routeIs('users.proposals.review') || request()->routeIs('users.proposals.witness') ? true : false;
        @endphp
        <li class="nav-item {{ $active ? 'active' : '' }}">
            <a class="nav-link position-relative {{ $active ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#proposalManage"
                aria-expanded="{{ $active ? 'true' : 'false' }}" aria-controls="proposalManage">
                <i class="fa-solid fa-folder-open pr-2"></i>
                <span>Proposal</span>
                @if (getProposalCount() > 0)
                    <span class="position-absolute top-50 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ getProposalCount() }}
                    </span>
                @endif
            </a>
            <div id="proposalManage" class="mt-2 collapse {{ $active ? 'show' : '' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Proposal Management</h6>
                    <a class="collapse-item {{ request()->routeIs('users.proposals.inbox') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.proposals.inbox') }}">
                        <i class="fa-solid fa-inbox-in pr-2"></i>
                        <span>Inbox</span>
                        @if (getProposalCount('inbox') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('inbox') }}
                            </span>
                        @endif
                    </a>
                    <a class="collapse-item {{ request()->routeIs('users.proposals.send') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.proposals.send') }}">
                        <i class="fa-solid fa-inbox-out pr-2"></i>
                        <span>Send</span>
                        @if (getProposalCount('send') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('send') }}
                            </span>
                        @endif
                    </a>
                    <a class="collapse-item {{ request()->routeIs('users.proposals.signed') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.proposals.signed') }}">
                        <i class="fa-solid fa-signature pr-2"></i>
                        <span>Signed</span>
                        @if (getProposalCount('signed') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('signed') }}
                            </span>
                        @endif
                    </a>
                    <a class="collapse-item {{ request()->routeIs('users.proposals.review') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.proposals.review') }}">
                        <i class="fa-solid fa-star-sharp pr-2"></i>
                        <span>Review</span>
                        {{-- @if (getProposalCount('manage') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('manage') }}
                            </span>
                        @endif --}}
                    </a>
                    <a class="collapse-item {{ request()->routeIs('users.proposals.witness') ? 'active bg-primary text-white' : '' }}" href="{{ route('users.proposals.witness') }}">
                        <i class="fa-solid fa-graduation-cap pr-2"></i>
                        <span>Witness</span>
                        {{-- @if (getProposalCount('manage') > 0)
                            <span class="ml-2 badge bg-danger">
                                {{ getProposalCount('manage') }}
                            </span>
                        @endif --}}
                    </a>
                </div>
            </div>
        </li>
    @endcan
    <li class="nav-item {{ request()->routeIs('users.billing.index') ? 'active' : '' }}">
        <a class="nav-link py-2" href="{{ route('users.billing.index') }}">
            <i class="fas fa-solid fa-money-bills pr-1"></i>
            <span>Billing</span>
        </a>
    </li>
    {{-- @canany(['content-list', 'content-playlist-list', 'youtube-playlist-list'])
        <hr class="sidebar-divider">
        <div class="sidebar-heading"> Vodcaster </div>
        <li class="nav-item {{ request()->routeIs('users.content') ? 'active' : '' }}">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#vodcastDropDown"
                aria-expanded="false" aria-controls="vodcastDropDown">
                <i class="fas fa-podcast pr-1"></i>
                <span>Vodcast</span>
            </a>
            <div id="vodcastDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Vodcast</h6>
                    @can('content-list')
                        <a class="collapse-item" href="{{ route('users.content') }}">
                            <i class="fas fa-list pr-1"></i>
                            <span>Content List</span>
                        </a>
                    @endcan
                    @can('content-playlist-list')
                        <a class="collapse-item" href="{{ route('users.content.playlist') }}">
                            <i class="fas fa-list pr-1"></i>
                            <span>Content Playlist</span>
                        </a>
                    @endcan
                    @can('youtube-playlist-list')
                        <a class="collapse-item" href="{{ route('users.youtube.playlist') }}">
                            <i class="fas fa-list pr-1"></i>
                            <span>Youtube Playlist</span>
                        </a>
                    @endcan
                </div>
            </div>
        </li>
    @endcanany --}}
    {{-- @canany(['view-playlist'])
        <hr class="sidebar-divider">
        <div class="sidebar-heading"> Views </div>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#playlistDropDown"
                aria-expanded="true" aria-controls="playlistDropDown">
                <i class="fas fa-list pr-1"></i>
                <span>Playlist</span>
            </a>
            <div id="playlistDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">View Contents</h6>
                    @can('view-playlist')
                        <a class="collapse-item" href="{{ route('users.view.playlist') }}">
                            <i class="fas fa-list pr-1"></i>
                            <span>Playlist Views</span>
                        </a>
                    @endcan
                    <a class="collapse-item" href="{{ route('users.view.playlist') }}">
                        <i class="fa-solid fa-rectangle-vertical-history pr-1"></i>
                        <span>History Views</span>
                    </a>
                </div>
            </div>
        </li>
    @endcanany --}}

    {{-- @hasrole('Admin')
        <!-- Divider -->
        <hr class="sidebar-divider">
        <!-- Heading -->
        <div class="sidebar-heading"> Admin Section </div>
        <!-- Nav Item - Pages Collapse Menu -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#taTpDropDown"
                aria-expanded="true" aria-controls="taTpDropDown">
                <i class="fas fa-user-alt"></i>
                <span>User Management</span>
            </a>
            <div id="taTpDropDown" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">User Management:</h6>
                    <a class="collapse-item" href="{{ route('super-admin.index') }}">List</a>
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
    @endhasrole --}}
    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>
</ul>
