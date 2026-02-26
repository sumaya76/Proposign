<div class="modal fade" id="reviewSetupModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Reviewer Settings</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body row" style="min-height: 300px; max-height: 500px;">
                <div class="col-md-6 overflow-scroll">
                    <ul class="list-group" id="review-user-list"></ul>
                </div>
                {{-- Select Reviewer Member --}}
                <div class="col-md-6 card d-flex align-items-center justify-content-center shadow-sm">
                    <form id="reviewer-add-form" class="text-center w-75" method="POST">
                        @csrf

                        <!-- Proposal ID -->
                        <input type="hidden" name="proposal_id" value="" />

                        {{-- Reviewer Select Dropdown --}}
                        <div class="col-md-12 mb-3">
                            <label>Reviewer Member <span style="color:red;">*</span></label>

                            <select class="form-control @error('member') is-invalid @enderror" name="member">
                                <option value="" selected disabled>Select a reviewer member</option>

                                @foreach ($teams->where('type', 1) as $team)
                                    {{-- Prevent null user info --}}
                                    @if ($team->teamUserInfo && $team->teamUserInfo->id != null)
                                        <option value="{{ $team->team_user_id }}">
                                            {{ $team->teamUserInfo->fullName }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>

                            @error('member')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="button" class="btn btn-success w-100" onclick="reviewerSave()">
                            Add Member
                        </button>

                    </form>
                </div>
            </div>
            <div class="modal-footer">
                @can('team-create')
                    <div class="alert alert-info py-2" role="alert">If the member is not available, you can create member
                        to request it.</div>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#teamAddModal">
                        <span class="icon-container mr-2">
                            <i class="fa-solid fa-screen-users text-gray-400"></i>
                            <i class="fa-solid fa-plus plus-icon"></i>
                        </span>
                        Create Member
                    </button>
                @endcan
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                {{-- <button class="btn btn-success" id="submitBtn" onclick="submitSection()">
                    Create
                </button> --}}
            </div>
        </div>
    </div>
</div>
