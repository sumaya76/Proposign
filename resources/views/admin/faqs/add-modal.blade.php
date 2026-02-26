<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Create a new Faq</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="faq-add-form" class="row" method="POST" action="{{ route('super-admin.faq.create') }}">
                    @csrf
                    {{-- Question --}}
                    <div class="col-md-12 mb-3">
                        <label>Question<span style="color:red;">*</span></label>
                        <input type="text" class="form-control form-control-user @error('question') is-invalid @enderror" id="exampleQuestion" placeholder="Enter your question" name="question" value="{{ old('question') }}">

                        @error('question')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Answer --}}
                    <div class="col-md-12 mb-3">
                        <label>Answer<span style="color:red;">*</span></label>
                        <textarea name="answer" id="editor" rows="5" class="form-control" autofocus>{{ old('answer') }}</textarea>
                        @error('answer')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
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
                    onclick="event.preventDefault(); document.getElementById('faq-add-form').submit();">
                    Create
                </button>
            </div>
        </div>
    </div>
</div>
