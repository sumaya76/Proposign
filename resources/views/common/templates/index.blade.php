@php
    $layout = auth()->user()->hasRole('Admin') ? 'admin.layouts.app' : 'users.layouts.app';
@endphp
@extends($layout)


@section('title', 'Proposal List')
@section('css')
    @include('common.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid category-list">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Templates</h1>
        </div>
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header d-flex justify-content-between py-3">
                @if (request()->type == 'spacial')
                    <h6 class="m-0 lh-sm font-weight-bold text-primary">PS Templates</h6>
                @else
                    <h6 class="m-0 lh-sm font-weight-bold text-primary">My Templates</h6>
                @endif
                @hasrole('Admin')
                    <div class="text-right">
                        <button class="btn btn-sm btn-primary" onclick="addTemplates()">
                            <i class="fas fa-plus pr-2"></i>Add Template
                        </button>
                    </div>
                @endhasrole
            </div>
            <div class="card-body row">
                <div class="col-md-3" id="categories-group">
                    <ul class="list-group">
                        @if (request()->type != 'spacial')
                            <button class="list-group-item text-start active" data-cat="0"
                                onclick="showProposals(this)">All
                                Templates</button>
                        @endif
                        @foreach ($categories as $key => $category)
                            <button
                                class="list-group-item d-flex justify-content-between align-items-center {{ request()->type == 'spacial' && $key == 0 ? 'active' : '' }}"
                                data-cat="{{ $category->id }}" onclick="showProposals(this)">
                                {{ $category->name }}
                                @if (request()->type == 'spacial' && $category->is_public == 0)
                                    <i class="fa-solid fa-lock text-secondary"></i>
                                @endif
                            </button>
                        @endforeach
                    </ul>
                </div>
                <div class="col-md-9 rounded row m-0" id="proposal-view">
                </div>
            </div>
        </div>
    </div>

    @include('common.templates.add-modal')
    @include('common.templates.admin-add-modal')

@endsection

@section('scripts')
    @include('common.common.datatable_js')
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    @include('common.common.alert_js')
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            var dataId = urlParams.get('id');
            var dDataId = {{ $tdataId }};

            if (dDataId) {
                // 1. Set the ID value inside the hidden input
                $('#proposal-duplicate-form').find('input[name="id"]').val(dDataId);

                // 2. Show the modal
                $('#addModal').modal('show');
            }
        });
    </script>
    <script>
        // ----------------------------------------------------- Datatable
        $(document).ready(function() {
            showProposals($('#categories-group').find('.active'));
        });

        function showProposals(data) {
            $('#categories-group').find('.active').removeClass('active');
            $(data).addClass('active');
            var catId = $(data).attr('data-cat');
            getProposals(catId);
        }

        function getProposals(catId) {
            const userRole = "{{ auth()->user()->getRoleNames()->first() }}";
            $("#preloader").fadeIn(0);
            $.ajax({
                url: "{{ route('users.template.get') }}",
                method: "POST",
                data: {
                    cat_id: catId,
                    type: "{{ request()->type }}",
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    // console.log(data);
                    var view = '';
                    if (data.proposals.length > 0) {
                        data.proposals.forEach(item => {
                            console.log(item.cover);
                            var cover = "{{ asset('') }}" + item.cover;
                            var coverColor = item.cover == null ? 'style="background: linear-gradient(rgb(9, 27, 87) 0%, rgb(83, 120, 239) 100%); height: 200px;"':'';
                            var viewUrl = "{{ route('users.proposal.show', ':slug') }}".replace(
                                ':slug',
                                item.slug);
                            var html = '<div class="col-md-6">';
                            html += '<div class="card mb-4">';
                            html += '<div class="row m-0">';
                            html += '<div class="col-md-4 p-0 d-flex justify-content-center align-items-center" '+coverColor+'>';
                            html += '    <img src="' + cover +
                                    '" class="img-fluid rounded-start" alt="NO COVER">';
                            html += '</div>';
                            html += '<div class="col-md-8 p-0 position-relative">';
                            html += '<div class="card-body p-2">';
                            html += '<h5 class="card-title">' + item.title + '</h5>';
                            if (item.sections.length > 1) {
                                html += '<p class="card-text"><strong>Sections : </strong>' + item
                                    .sections.length + '</p>';
                            } else {
                                html += '<p class="card-text"><strong>Section : </strong>' + item
                                    .sections.length + '</p>';
                            }
                            html += '</div>';
                            html += '<div class="text-right m-2 position-absolute bottom-0 end-0">';
                            if (userRole !== 'Admin') {
                                html += '<button class="btn btn-sm btn-info mr-2" data-id = "' + item
                                    .id +
                                    '" onClick="useTo(this)">Apply</button>';
                            }
                            // html += '<a href="' + viewUrl + '" class="btn btn-sm btn-info" ><i class="fas fa-eye pr-1"></i> View</a>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';
                            html += '</div>';
                            view += html;
                        });
                    } else {
                        var html = '<div class="col-md-12">';
                        html += '<div class="card mb-4">';
                        html += '<div class="card-body text-center">';
                        html += '<h5 class="card-title m-0">No Template</h5>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        view += html;
                    }
                    $("#proposal-view").html(view);
                    $("#preloader").fadeOut(0);
                }
            });
        }

        function useTo(data) {
            var item = $(data).attr('data-id');
            console.log(item);
            swal.fire({
                title: "Are you sure?",
                text: "Use this proposal",
                icon: "info",
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: 'Create',
            }).then((result) => {
                if (result.value == true) {
                    $('#proposal-duplicate-form').find('input[name="id"]').val(item);
                    $('#addModal').modal('show');
                }
            });
        }

        function addTemplates() {
            var catId = $("#categories-group").find('.active').attr('data-cat');
            $("#template-add-form").find('input[name="cat_id"]').val(catId);

            $.ajax({
                url: "{{ route('users.template.get') }}",
                method: "POST",
                data: {
                    cat_id: catId,
                    type: "{{ request()->type }}",
                    "_token": "{{ csrf_token() }}"
                },
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    var view = '';
                    const proposalIds = data.proposals.map(p => p.id);
                    if (data.all_proposals.length > 0) {
                        data.all_proposals.forEach(item => {
                            // console.log(item);
                            var cover = "{{ asset('') }}" + item.cover;
                            var viewUrl = "{{ route('users.proposal.show', ':slug') }}".replace(
                                ':slug',
                                item.slug);
                            const hasMatch = proposalIds.includes(item.id);
                            var html = '';
                            html += '<div class="col-md-4">';
                            html += '    <div class="card mb-4">';
                            html += '        <div class="row m-0">';
                            html += '            <div class="col-md-4 p-0">';
                            html += '                <img src="' + cover +
                                '" class="img-fluid rounded-start" alt="...">';
                            html += '            </div>';
                            html += '            <div class="col-md-8 p-0 position-relative">';
                            html += '                <div class="card-body p-2">';
                            html +=
                                '                    <h6 class="card-title">' + item.title + '</h6>';
                            html += '                </div>';
                            html +=
                                '                <div class="text-right m-2 position-absolute bottom-0 end-0">';
                            html += '                    <div class="d-flex flex-row-reverse">';
                            if (hasMatch) {
                                html +=
                                    '                        <input type="checkbox" name="proposal_ids[]" value="' +
                                    item.id + '" checked>';
                            } else {

                                html +=
                                    '                        <input type="checkbox" name="proposal_ids[]" value="' +
                                    item.id + '">';
                            }
                            html += '                    </div>';
                            html += '                </div>';
                            html += '            </div>';
                            html += '        </div>';
                            html += '    </div>';
                            html += '</div>';
                            view += html;
                        });
                    } else {
                        var html = '<div class="col-md-12">';
                        html += '<div class="card mb-4">';
                        html += '<div class="card-body text-center">';
                        html += '<h5 class="card-title m-0">No Template</h5>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        view += html;
                    }
                    $("#proposals-add-view").html(view);
                    $("#addTemplateModal").find('#cat-name').text('( ' + data.category.name + ' )');

                    $("#addTemplateModal").modal('show');
                }
            });
        }
    </script>
@endsection
