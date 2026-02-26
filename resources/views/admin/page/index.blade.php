@extends('admin.layouts.app')
@section('title', 'Page Control')
@section('css')
    @include('admin.common.datatable_style')
@endsection
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">{{ $page->title }} page control</h1>
        </div>
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header d-flex justify-content-between py-3">
                <h5 class="m-0 font-weight-bold text-primary">Control Sections</h5>
                <div class="text-right">
                    {{-- <button class="btn btn-sm btn-warning" id="labelEdit" onclick="editLabel(this)" data-id=""><i class="fas fa-pen pr-2"></i>Edit</button>
                    <button class="btn btn-sm btn-danger" id="labelDelete" onclick="deleteLabel(this)" data-id=""><i class="fas fa-trash pr-2"></i>Delete</button> --}}
                    @can('page-update')
                        <button class="btn btn-sm btn-primary"
                            onclick="event.preventDefault(); document.getElementById('section-update-form').submit();"><i
                                class="fas fa-upload pr-2"></i>Publish</button>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <form id="section-update-form" class="row"
                    action="@can('page-update'){{ route('super-admin.page.publish') }}@endcan" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="page_id" value="{{ $page->id }}">
                    @foreach ($page->sections as $skey => $section)
                        <input type="hidden" name="sections[{{ $section->id }}]">
                        <div class="col-md-12 mb-3">
                            <fieldset class="border rounded p-3 mb-4">
                                <legend class="border rounded w-auto px-3 float-none">{{ $section->title }}</legend>
                                <div class="row">
                                    @foreach ($section->fields as $fkey => $field)
                                        @if ($field->field_type == 'video')
                                            <div class="col-md-6 mb-3">
                                                <label>{{ $field->field_name }} <span style="color:red;">*</span></label>
                                                <div class="form-group">
                                                    <input type="file"
                                                        name="sections[{{ $section->id }}][{{ $field->id }}]"
                                                        class="pt-1 form-control d-none" id="select-video" accept="video/*">
                                                    <label class="btn btn-sm btn-primary rounded m-0" for="select-video"><i
                                                            class="fas fa-image pr-2"></i> Select Video<label>
                                                </div>
                                                <video width="50%" controls>
                                                    <source src="{{ asset($field->value) }}" type="video/mp4">
                                                </video>
                                                @error('sections.' . $section->id . '.' . $field->id)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        @elseif ($field->field_type == 'button_text')
                                            <div class="col-md-6 mb-3">
                                                <label>{{ $field->field_name }} <span style="color:red;">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">{{ url('/') }}/</span>
                                                    <input type="text"
                                                        name="sections[{{ $section->id }}][{{ $field->id }}]"
                                                        class="form-control @error('sections.' . $section->id . '.' . $field->id) is-invalid @enderror"
                                                        placeholder="Enter {{ $section->title }} {{ $field->field_name }}"
                                                        value="{{ old('sections.' . $section->id . '.' . $field->id) ?? $field->value }}">
                                                </div>
                                                @error('sections.' . $section->id . '.' . $field->id)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        @elseif ($field->field_type == 'button_link')
                                            <div class="col-md-6 mb-3">
                                                <label>{{ $field->field_name }} <span style="color:red;">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text">{{ url('/') }}/</span>
                                                    <input type="text"
                                                        name="sections[{{ $section->id }}][{{ $field->id }}]"
                                                        class="form-control @error('sections.' . $section->id . '.' . $field->id) is-invalid @enderror"
                                                        placeholder="Enter {{ $section->title }} {{ $field->field_name }}"
                                                        value="{{ old('sections.' . $section->id . '.' . $field->id) ?? $field->value }}">
                                                </div>
                                                @error('sections.' . $section->id . '.' . $field->id)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        @elseif ($field->field_type == 'image')
                                            @if ($field->dimension == null)
                                                $field->dimension = "500x500";
                                            @endif
                                            <div class="col-md-6 mb-3">
                                                <div class="form-group">
                                                    <input type="hidden"
                                                        id="sections_{{ $section->id }}_{{ $field->id }}_baseImage"
                                                        name="sections[{{ $section->id }}][{{ $field->id }}]" />
                                                    <input type="file"
                                                        name="sections_{{ $section->id }}_{{ $field->id }}"
                                                        onchange="fileDetailsCrop(this)"
                                                        data-size="{{ $field->dimension }}"
                                                        data-ratio="{{ getAspectRatio($field->dimension) }}"
                                                        id="sections-{{ $section->id }}-{{ $field->id }}"
                                                        class="image pt-1 form-control d-none" accept="image/*">
                                                    <label class="btn btn-sm btn-primary rounded m-0"
                                                        for="sections-{{ $section->id }}-{{ $field->id }}"><i
                                                            class="fas fa-image pr-2"></i> {{ $field->field_name }}<label>
                                                </div>
                                                @error('sections.' . $section->id . '.' . $field->id)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                <div class="border rounded d-flex justify-content-center align-items-center"
                                                    id="sections_{{ $section->id }}_{{ $field->id }}_preview"
                                                    style="height: 116px; background-color: #ececec;">
                                                    @if ($field->value != null && $field->value != '')
                                                        <img class="border" src="{{ asset($field->value) }}"
                                                            height="100%" />
                                                    @else
                                                        <label class="rounded m-0" id="noimage">No Image</label>
                                                    @endif
                                                </div>

                                            </div>
                                        @elseif ($field->field_type == 'textarea')
                                            <div class="col-md-12 mb-3">
                                                <label>{{ $field->field_name }} <span style="color:red;">*</span></label>
                                                <textarea name="sections[{{ $section->id }}][{{ $field->id }}]"
                                                    class="form-control @error('sections.' . $section->id . '.' . $field->id) is-invalid @enderror" id="editor"
                                                    cols="5" rows="5">{{ old('sections.' . $section->id . '.' . $field->id) ?? $field->value }}</textarea>
                                                @error('sections.' . $section->id . '.' . $field->id)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        @else
                                            <div class="col-md-6 mb-3">
                                                <label>{{ $field->field_name }} <span style="color:red;">*</span></label>
                                                <input type="text"
                                                    name="sections[{{ $section->id }}][{{ $field->id }}]"
                                                    class="form-control @error('sections.' . $section->id . '.' . $field->id) is-invalid @enderror"
                                                    placeholder="Enter {{ $section->title }} {{ $field->field_name }}"
                                                    name=""
                                                    value="{{ old('sections.' . $section->id . '.' . $field->id) ?? $field->value }}">
                                                @error('sections.' . $section->id . '.' . $field->id)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        @endif
                                    @endforeach
                                    <div class="col-md-12 mb-3 d-flex justify-content-end">
                                        <div class="" style="min-width: 15%;">
                                            {{-- <label>Status <span style="color:red;">*</span></label> --}}
                                            <select name="sections[{{ $section->id }}][status]"
                                                class="form-control @error('sections.' . $section->id . '.status') is-invalid @enderror">
                                                <option value="0" @if ($section->status == 0) selected @endif>
                                                    Inactive</option>
                                                <option value="1" @if ($section->status == 1) selected @endif>
                                                    Active</option>
                                            </select>
                                            @error('sections.' . $section->id . '.status')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    @endforeach
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    @include('admin.common.datatable_js')
    <script src="{{ asset('admin/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: "{{ session('error') }}",
                    showConfirmButton: false,
                    timerProgressBar: true,
                    timer: 1500
                });
            });
        </script>
    @endif
    {{-- @if ($errors->any())
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let errorMessages = '';
            @foreach ($errors->all() as $error)
                errorMessages += '{{ $error }}<br>';
            @endforeach

            Swal.fire({
                icon: 'error',
                title: 'Field Error',
                html: errorMessages,
                showConfirmButton: false,
                timerProgressBar: true,
                timer: 1500
            });
        });
    </script>
@endif --}}
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
