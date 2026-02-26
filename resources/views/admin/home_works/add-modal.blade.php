<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Create a new Home Feature Work</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="work-add-form" class="row" method="POST" action="{{ route('super-admin.home.work.create') }}" enctype="multipart/form-data">
                    @csrf
                    {{-- First Name --}}
                    <div class="col-md-12 mb-3">
                        <label>Title <span style="color:red;">*</span></label>
                        <input type="text" class="form-control form-control-user @error('title') is-invalid @enderror" id="exampleFirstName" placeholder="Enter your work title" name="title" value="{{ old('title') }}">

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Short Description --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label class="form-label" for="short_description">Short Description</label>
                            <textarea name="short_description" id="editor" rows="5" class="form-control" autofocus>{{ old('short_description') }}</textarea>
                        </div>
                    </div>
                    {{-- Description --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea name="description" id="editor1" rows="5" class="form-control" autofocus>{{ old('description') }}</textarea>
                        </div>
                    </div>
                    {{-- Video --}}
                    <div class="col-md-12 mb-3">
                        <label>Video Url</label>
                        <input type="text" class="form-control form-control-user" id="exampleFirstName" placeholder="Enter your work video url" name="work_video" value="{{ old('work_video') }}">
                    </div>

                    {{-- <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="file" name="work_video" id="work_video-video" class="video pt-1 form-control d-none" accept="video/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="work_video-video"><i class="fas fa-video pr-2"></i> Select Video<label>
                        </div>
                        <video width="50%" controls>
                            <source src="" type="video/mp4">
                        </video>
                    </div> --}}
                    {{-- Image --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="work_image_baseImage" name="work_image_baseImage" value="" />
                            <input type="file" name="work_image" onchange="fileDetailsCrop(this)" data-size="2052x2052" data-ratio="1/1" id="work_image-image" class="image pt-1 form-control d-none" accept="image/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="work_image-image"><i class="fas fa-image pr-2"></i> Select Image<label>
                        </div>
                        <div class="border rounded d-flex justify-content-center align-items-center" id="work_image_preview" style="height: 150px; background-color: #ececec;">
                            <label class="rounded m-0" id="noimage">No Image</label>
                        </div>
                    </div>
                    {{-- Details Image --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="details_image_baseImage" name="details_image_baseImage" value="" />
                            <input type="file" name="details_image" onchange="fileDetailsCrop(this)" data-size="449x304" data-ratio="4.49/3.04" id="details_image-image" class="image pt-1 form-control d-none" accept="image/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="details_image-image"><i class="fas fa-image pr-2"></i> Select Details Image<label>
                        </div>
                        <div class="border rounded d-flex justify-content-center align-items-center" id="details_image_preview" style="height: 150px; background-color: #ececec;">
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
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success"
                    onclick="event.preventDefault(); document.getElementById('work-add-form').submit();">
                    Create
                </button>
            </div>
        </div>
    </div>
</div>
