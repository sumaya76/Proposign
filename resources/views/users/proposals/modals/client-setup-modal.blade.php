<div class="modal fade" id="clientSetupModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Client Setup</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="client-change-form" method="POST" action="{{ route('users.proposal.change.client') }}">
                    @csrf
                    <input type="hidden" name="proposal_id" value="{{ $proposal->id }}" />
                    {{-- Select client --}}
                    <label>Client  <span style="color:red;">*</span></label>
                    <select class="form-control form-control-user @error('client_id') is-invalid @enderror"
                        name="client_id">
                        <option value="" selected disabled>Select a client</option>
                        @foreach (getClientsForProposal() as $client)
                            {{-- @if ($client->userInfo->email_verified_at) --}}
                            <option value="{{ $client->userInfo->id }}" @if ($client->userInfo->id == $proposal->client_id) selected @endif>{{ $client->userInfo->first_name . ' ' . $client->userInfo->last_name }}</option>
                            {{-- @endif --}}
                        @endforeach
                    </select>
                    @error('client_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </form>
            </div>
            <div class="modal-footer">
                @can('client-create')
                    <div class="alert alert-info py-2" role="alert">If the client is not available, you can add client it.</div>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#clientAddModal">
                        <i class="fa-solid fa-users-medical mr-2 text-gray-400"></i>
                        Add Client
                    </button>
                @endcan
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success" id="submitBtn" onclick="event.preventDefault(); document.getElementById('client-change-form').submit();">
                    Change
                </button>
            </div>
        </div>
    </div>
</div>
