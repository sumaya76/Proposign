<div class="modal fade addProposal" id="proposalAddModal" tabindex="-1" role="dialog" aria-labelledby="proposalAddModal"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="proposalAddModal">Create a new propasal</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="proposal-add-form" class="row" method="POST"
                    action="{{ route('users.proposal.create') }}">
                    @csrf
                    {{-- Select client --}}
                    <div class="col-md-12 mb-3">
                        <input type="hidden" id="proposal_ai_check" name="proposal_ai_check" value="">
                        <label>Client</label>
                        <select class="form-control form-control-user @error('client_id') is-invalid @enderror"
                            name="client_id">
                            <option value="" selected disabled>Select a client</option>
                            @foreach (getClientsForProposal() as $client)
                            @if ($client->userInfo->id != null)
                                {{-- @if ($client->userInfo->email_verified_at) --}}
                                <option value="{{ $client->userInfo->id }}">
                                    {{ $client->userInfo->first_name . ' ' . $client->userInfo->last_name }}</option>
                                    @endif
                                {{-- @endif --}}
                            @endforeach
                        </select>
                        @error('client_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Proposal Title --}}
                    <div class="col-md-12 mb-3">
                        <label>Proposal Title <span style="color:red;">*</span></label>
                        <input type="text"
                            class="form-control form-control-user @error('title') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your proposal title" name="title"
                            value="{{ old('title') }}">

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Select status --}}
                    {{-- <div class="col-md-12 mb-3">
                        <label>Status <span style="color:red;">*</span></label>
                        <select class="form-control form-control-user @error('status') is-invalid @enderror" name="status">
                            <option value="0" selected>Draft</option>
                            <option value="1">Active</option>
                            <option value="3">Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div> --}}
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success"
                    onclick="event.preventDefault(); document.getElementById('proposal-add-form').submit();">
                    Create
                </button>
            </div>
        </div>
    </div>
</div>
