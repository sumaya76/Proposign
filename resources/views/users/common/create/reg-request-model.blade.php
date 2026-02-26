<div class="modal fade" id="regRequestModal" tabindex="-1" role="dialog" aria-labelledby="regRequestModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="regRequestModal">Request for registration</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="reg-request-form" class="row" method="POST" action="{{ route('users.registration.request.create') }}">
                    @csrf
                    <div class="col-md-12 mb-4">
                        <input type="email" class="form-control" placeholder="Enter Email"
                                name="email" aria-describedby="button-find-team" value="{{ old('email') }}">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- <div class="col-md-12 mb-4">
                        <input type="text" class="form-control" placeholder="Enter message title (Optanal)" name="title" aria-describedby="button-find-team" value="{{ old('title') }}">
                    </div>
                    <div class="col-md-12 mb-4">
                        <textarea class="form-control" placeholder="Enter your message (Optanal)" name="message" cols="30" rows="8">{{ old('message') }}</textarea>
                    </div> --}}
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success"
                    onclick="event.preventDefault(); document.getElementById('reg-request-form').submit();">
                    Send
                </button>
            </div>
        </div>
    </div>
</div>
