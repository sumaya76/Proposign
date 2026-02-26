@extends('admin.layouts.app')

@section('title', 'Users List')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Users</h1>
            <div class="row">
                <div class="col-md-6">
                    <a href="{{ route('super-admin.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Add New
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('super-admin.export') }}" class="btn btn-sm btn-success">
                        <i class="fas fa-check"></i> Export To Excel
                    </a>
                </div>

            </div>

        </div>

        {{-- Alert Messages --}}
        @include('admin.common.alert')
        {{-- Search form (searches name, email, phone) --}}
        <form method="GET" action="{{ route('super-admin.users.searchsubmit') }}" class="mb-4">
            {{-- @csrf --}}
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Search by Name, Email or Phone">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary">Search</button>
                    <a href="{{ route('super-admin.users') }}" class="btn btn-secondary">Clear</a>
                </div>
            </div>
        </form>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">All Users</h6>

            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th width="5%">##</th>
                                <th width="20%">Name</th>
                                <th width="20%">Email</th>
                                <th width="15%">Mobile</th>
                                <th width="10%">Plan</th>
                                <th width="10%">Role</th>
                                <th width="10%">Trending</th>
                                <th width="10%">Status</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $key => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $key }}</td>

                                    <td>{{ $user->full_name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->mobile_number }}</td>
                                    @if ($user->user_plans->where('status', 1)->first())
                                        <td>{{ $user->user_plans->where('status', 1)->first()->plan->title }}</td>
                                    @else
                                        <td>N/A</td>
                                    @endif
                                    <td>{{ $user->roles ? $user->roles->pluck('name')->first() : 'N/A' }}</td>
                                    <td>
                                        @if ($user->trending == 0)
                                            <span class="badge badge-danger">Inactive</span>
                                        @elseif ($user->trending == 1)
                                            <span class="badge badge-success">Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($user->status == 0)
                                            <span class="badge badge-danger">Inactive</span>
                                        @elseif ($user->status == 1)
                                            <span class="badge badge-success">Active</span>
                                        @endif
                                    </td>
                                    <td style="display: flex">
                                        <a class="btn btn-info m-2" href="#" data-toggle="modal"
                                            data-target="#planAssignModal" data-user-id="{{ $user->id }}">
                                            <i class="fas fa-task"></i>
                                        </a>
                                        @if ($user->status == 0)
                                            <a href="{{ route('super-admin.status', ['user_id' => $user->id, 'status' => 1]) }}"
                                                class="btn btn-success m-2">
                                                <i class="fa fa-check"></i>
                                            </a>
                                        @elseif ($user->status == 1)
                                            <a href="{{ route('super-admin.status', ['user_id' => $user->id, 'status' => 0]) }}"
                                                class="btn btn-danger m-2">
                                                <i class="fa fa-ban"></i>
                                            </a>
                                        @endif
                                        <a class="btn btn-danger m-2" href="#" data-toggle="modal"
                                            data-target="#deleteModal" data-user-id="{{ $user->id }}">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <a href="{{ route('super-admin.edit', ['user' => $user->id]) }}"
                                            class="btn btn-primary m-2">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $users->appends(['search' => request('search')])->links() }}

                </div>
            </div>
        </div>

    </div>

    @include('admin.users.delete-modal')

@endsection

@section('scripts')
    <script>
        $('#planAssignModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var userId = button.data('user-id'); // Extract info from data-* attributes
            var modal = $(this);
            modal.find('#modal_user_id').val(userId); // Set the hidden input value
        });

        $('#deleteModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var userId = button.data('user-id'); // Extract info from data-* attributes
            var modal = $(this);
            // Set the form action dynamically
            var actionUrl = "{{ url('super-admin/delete') }}/" + userId;
            modal.find('#user-delete-form').attr('action', actionUrl);
            modal.find('#modal_delete_user_id').val(userId);
        });
    </script>
@endsection
