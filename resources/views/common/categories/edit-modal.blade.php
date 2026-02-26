<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Edit this category</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="category-edit-form" class="row" method="POST"
                    action="{{ route('users.category.update') }}">
                    @csrf
                    {{-- First Name --}}
                    <input type="hidden" name="id" name="id" value="">
                    <div class="col-md-12 mb-3">
                        <label>Category Title <span style="color:red;">*</span></label>
                        <input type="text"
                            class="form-control form-control-user @error('title') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your category title" name="title"
                            value="{{ old('title') }}">

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Image --}}
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="cat_edit_image_baseImage" name="cat_edit_image_baseImage"
                                value="" />
                            <input type="file" name="cat_edit_image" onchange="fileDetailsCrop(this)"
                                data-size="1532x864" data-ratio="5.31/3" id="cat_edit_image-image"
                                class="image pt-1 form-control d-none" accept="image/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="cat_edit_image-image"><i
                                    class="fas fa-image pr-2"></i> Select Image<label>
                        </div>
                        <div class="border rounded d-flex justify-content-center align-items-center"
                            id="cat_edit_image_preview" style="height: 150px; background-color: #ececec;">
                            <label class="rounded m-0" id="noimage">No Image</label>
                        </div>
                    </div>
                    {{-- Status --}}
                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control form-control-user @error('status') is-invalid @enderror"
                            name="status">
                            <option selected disabled>Select Status</option>
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Description --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label class="form-label" for="description">Description</label>
                            <textarea name="description" id="ckeditor" rows="5" class="form-control ckeditor" autofocus>{{ old('description') }}</textarea>
                        </div>
                    </div>

                    {{-- Is Public --}}
                    @if (auth()->user()->hasRole('Admin'))
                        <div class="col-sm-6 mb-3">
                            <label class="form-label">Public (Only admin privileges)</label>
                            <select class="form-control form-control-user @error('is_public') is-invalid @enderror"
                                name="is_public">
                                <option value="1" selected>Public</option>
                                <option value="0">Private</option>
                            </select>
                            @error('is_public')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success"
                    onclick="event.preventDefault(); document.getElementById('category-edit-form').submit();">
                    Update
                </button>
            </div>
        </div>
    </div>
</div>
