<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Create a new Blog</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="blog-add-form" class="row" method="POST" action="{{ route('super-admin.blog.create') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="col-md-12 mb-3">
                        <label>Category <span style="color:red;">*</span></label>
                        <select name="category_id" id="" class="form-control form-control-user @error('category_id') is-invalid @enderror">
                           @foreach($blogCategories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    {{-- First Name --}}
                    <div class="col-md-12 mb-3">
                        <label>Title <span style="color:red;">*</span></label>
                        <input type="text" class="form-control form-control-user @error('title') is-invalid @enderror" id="exampleFirstName" placeholder="Enter your title" name="title" value="{{ old('title') }}">

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Media Names --}}
                    <div class="col-md-12 mb-3">
                        <label>Tag Names <span style="color:red;">*</span></label>
                        <input type="text" class="form-control form-control-user @error('media_name') is-invalid @enderror" id="exampleMediaName" placeholder="Enter your Tag Name Ex: tag1, tag2" name="media_name" value="{{ old('media_name') }}">

                        @error('media_name')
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
                        <label>Video Url<span style="color:red;">*</span></label>
                        <input type="text" class="form-control form-control-user" id="exampleFirstName" placeholder="Enter your Video Link" name="video_url" value="{{ old('video_url') }}">
                    </div>
                    
                    {{-- Image --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="blog_image_baseImage" name="blog_image_baseImage" value="" />
                            <input type="file" name="blog_image" onchange="fileDetailsCrop(this)" data-size="265x247" data-ratio="2.65/2.47" id="blog_image-image" class="image pt-1 form-control d-none" accept="image/*">
                            <label class="btn btn-sm btn-primary rounded m-0" for="blog_image-image"><i class="fas fa-image pr-2"></i> Select Image<label>
                        </div>
                        <div class="border rounded d-flex justify-content-center align-items-center" id="blog_image_preview" style="height: 150px; background-color: #ececec;">
                            <label class="rounded m-0" id="noimage">No Image</label>
                        </div>
                    </div>

                    {{-- Details Image --}}
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <input type="hidden" id="details_image_baseImage" name="details_image_baseImage" value="" />
                            <input type="file" name="details_image" onchange="fileDetailsCrop(this)" data-size="780x400" data-ratio="7.80/4" id="details_image-image" class="image pt-1 form-control d-none" accept="image/*">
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
                    {{-- Select is_success --}}
                    <div class="col-md-6 mb-3">
                        <label>Is Success <span style="color:red;">*</span></label>
                        <select class="form-control form-control-user @error('is_success') is-invalid @enderror"
                            name="is_success">
                            <option value="1" selected>Yes</option>
                            <option value="0">No</option>
                        </select>
                        @error('is_success')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success"
                    onclick="event.preventDefault(); document.getElementById('blog-add-form').submit();">
                    Create
                </button>
            </div>
        </div>
    </div>
</div>
