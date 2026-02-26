<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalExample" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalExample">Edit this Home Feature Work</h5>
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="work-edit-form" class="row" method="POST" action="{{ route('super-admin.home.work.update') }}">
                    @csrf
                    {{-- First Name --}}
                    <input type="hidden" name="id" name="id" value="">
                    <div class="col-md-12 mb-3">
                        <label>Title <span style="color:red;">*</span></label>
                        <input type="text" class="form-control form-control-user @error('title') is-invalid @enderror" id="exampleFirstName" placeholder="Enter your category title" name="title" value="{{ old('title') }}">

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Short Description --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label class="form-label" for="short_description">Short Description</label>
                            <textarea name="short_description" id="editor2" rows="5" class="form-control" autofocus>{{ old('short_description') }}</textarea>
                        </div>
                    </div>
                    {{-- Description --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea name="description" id="editor3" rows="5" class="form-control" autofocus>{{ old('description') }}</textarea>
                        </div>
                    </div>

                    {{-- Video --}}
                    <div class="col-md-12 mb-3">
                        <label>Video Url</label>
                        <input type="text" class="form-control form-control-user" id="exampleFirstName" placeholder="Enter your work video url" name="work_video" value="{{ old('work_video') }}">
                    </div>

                    {{-- Image --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="work_edit_image_baseImage" name="work_edit_image_baseImage" value="" />
                            <input type="file" name="work_edit_image" onchange="fileDetailsCrop(this)" data-size="2052x2052" data-ratio="1/1" id="work_edit_image-image" class="image pt-1 form-control d-none" accept="image/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="work_edit_image-image"><i class="fas fa-image pr-2"></i> Select Image<label>
                        </div>
                        <div class="border rounded d-flex justify-content-center align-items-center" id="work_edit_image_preview" style="height: 150px; background-color: #ececec;">
                            <label class="rounded m-0" id="noimage">No Image</label>
                        </div>
                    </div>

                    {{--Details Image --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="details_edit_image_baseImage" name="details_edit_image_baseImage" value="" />
                            <input type="file" name="details_edit_image" onchange="fileDetailsCrop(this)" data-size="449x304" data-ratio="4.49/3.04" id="details_edit_image-image" class="image pt-1 form-control d-none" accept="image/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="details_edit_image-image"><i class="fas fa-image pr-2"></i> Select Details Image<label>
                        </div>
                        <div class="border rounded d-flex justify-content-center align-items-center" id="details_edit_image_preview" style="height: 150px; background-color: #ececec;">
                            <label class="rounded m-0" id="noimage">No Image</label>
                        </div>
                    </div>
                    {{-- Select status --}}
                    <div class="col-md-6 mb-3">
                        <label>Status <span style="color:red;">*</span></label>
                        <select class="form-control form-control-user @error('status') is-invalid @enderror"
                            name="status">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success"
                    onclick="event.preventDefault(); document.getElementById('work-edit-form').submit();">
                    Update
                </button>
            </div>
        </div>
    </div>
</div>
