<div class="modal fade" id="sectionCreatorCommentModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Comment Review</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body row">
                <div class="col-md-6 overflow-scroll" style="min-height: 300px; max-height: 500px;">
                    <div class="btn-group-vertical w-100" id="section-creator-comment-list"></div>
                </div>
                <div class="col-md-6 card d-flex align-items-center justify-content-center shadow-sm">
                    <form id="section-creator-comment-form" class="text-center m-3" method="POST">
                        @csrf
                        <input type="hidden" name="section_id" value="" />
                        <input type="hidden" name="comment_id" value="" />
                        <div class="border mb-3 p-2" id="comment-info">
                            <strong class="text-danger">Select a comment</strong>
                        </div>
                        <select class="form-control mb-3" name="status">
                            <option value="" selected disabled>Select comment status</option>
                            <option value="0">{{ __('Pending') }}</option>
                            <option value="1">{{ __('Approve') }}</option>
                            <option value="2">{{ __('Decline') }}</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <button type="button" class="btn btn-success" id="submitBtn" onclick="sectionCommentUpdate()">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
            {{-- <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">

                    </div>
                    <form id="section-comment-form" class="col-md-6 row" method="POST" action="{{ route('users.section.add') }}">
                        @csrf
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <textarea name="comment" cols="59" rows="5" class="form-control" autofocus>{{ old('comment') }}</textarea>
                            </div>
                        </div>
                    </form>
                </div>
            </div> --}}
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                {{-- <button class="btn btn-success" id="submitBtn" onclick="submitSection()">Create</button> --}}
            </div>
        </div>
    </div>
</div>
