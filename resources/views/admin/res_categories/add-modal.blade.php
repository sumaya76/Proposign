<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Create a new resource category</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="resource-category-add-form" class="row" method="POST" action="{{ route('super-admin.resource.category.create') }}">
                    @csrf
                    {{-- First Name --}}
                    <div class="col-md-12 mb-3">
                        <label>Category Name <span style="color:red;">*</span></label>
                        <input type="text" class="form-control form-control-user @error('name') is-invalid @enderror" id="exampleFirstName" placeholder="Enter your resource category name" name="name" value="{{ old('name') }}">

                        @error('name')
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

                    {{-- Image --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="res_image_baseImage" name="res_image_baseImage" value="" />
                            <input type="file" name="res_image" onchange="fileDetailsCrop(this)" data-size="449x304" data-ratio="4.49/3.04" id="res_image-image" class="image pt-1 form-control d-none" accept="image/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="res_image-image"><i class="fas fa-image pr-2"></i> Select Image<label>
                        </div>
                        <div class="border rounded d-flex justify-content-center align-items-center" id="res_image_preview" style="height: 150px; background-color: #ececec;">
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
                    onclick="event.preventDefault(); document.getElementById('resource-category-add-form').submit();">
                    Create
                </button>
            </div>
        </div>
    </div>
</div>
