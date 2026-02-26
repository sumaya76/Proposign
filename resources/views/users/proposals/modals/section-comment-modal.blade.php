<div class="modal fade" id="sectionCommentModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Comments</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body row">
                <div class="col-md-6 overflow-scroll" style="min-height: 300px; max-height: 500px;">
                    <ul class="list-group" id="section-comment-list"></ul>
                </div>
                <div class="col-md-6 card d-flex align-items-center justify-content-center shadow-sm">
                    <form id="section-comment-form" class="text-center m-3" method="POST">
                        @csrf
                        <input type="hidden" name="section_id" value="" />
                        <textarea name="comment" cols="59" rows="5" class="form-control mb-3" autofocus placeholder="Enter your comments">{{ old('comment') }}</textarea>
                        @error('comment')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                        <div class="d-flex align-items-center justify-content-center mt-3">
                            <button type="button" class="btn btn-success" id="submitBtn" onclick="sectionCommentSave()">Submit</button>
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
