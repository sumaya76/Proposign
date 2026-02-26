<nav class="container-fluid bg-white topbar mb-4 static-top shadow d-flex align-items-center justify-content-between">

    <!-- Sidebar Toggle (Topbar) -->
    <div class="d-flex align-items-center justify-content-between">
        <button class="btn btn-sm btn-primary" type="button" data-toggle="collapse"
            data-target="#sidebarMenu"aria-expanded="false" aria-controls="sidebarMenu"><i
                class="fas fa-list fa-sm"></i></button>
        {{-- <div class="border rounded client-info ml-2 p-2 fs-6 fw-normal">
        </div> --}}
        <div class="ml-3">
            @if ($proposal->user_id == Auth()->user()->id)
            <button class="btn btn-sm btn-info" disabled type="button">Creator</h5>
            @else
            <button class="btn btn-sm btn-info" disabled type="button">Client / Reviewer</h5>
            @endif
        </div>
        @if ($proposal->user_id == Auth()->user()->id)
        <a href="{{ route('users.proposal.download', $proposal->slug) }}" class="btn btn-sm btn-primary ml-2 downloadbtn"><i class="fa-solid fa-file-pdf"></i> Download PDF</a>
        @endif
    </div>

    <!-- buttons -->
    <div class="d-flex align-items-center align-items-right justify-content-between">
        {{-- @if ($proposal->status != 2)
            @if ($control)
                @can('proposal-create', 'proposal-edit')
                    <div class="form-group m-0 mr-2">
                        <input type="file" name="logo" onchange="fileProposalsCrop(this)" data-size="300x150"
                            data-ratio="16x8" id="logo_image" class="proposal-image pt-1 form-control d-none"
                            accept="image/*">
                        <label class="btn btn-sm btn-primary rounded m-0" for="logo_image">
                            <i class="fas fa-image pr-2"></i>Logo
                            <label>
                    </div>
                @endcan
                @can('proposal-create', 'proposal-edit')
                    <div class="form-group m-0 mr-2">
                        <input type="file" name="cover" onchange="fileProposalsCrop(this)" data-size="900x1250"
                            data-ratio="9/12.5" id="cover_image" class="proposal-image pt-1 form-control d-none"
                            accept="image/*">
                        <label class="btn btn-sm btn-primary rounded m-0" for="cover_image"><i
                                class="fas fa-image pr-2"></i>Cover<label>
                    </div>
                @endcan
                @can('proposal-create', 'proposal-edit')
                    <button class="btn btn-sm btn-primary mr-2" type="submit" onclick="saveData(this)"
                        data-id="{{ $proposal->id }}"><i class="fas fa-save pr-2"></i>Save</button>
                @endcan
                @can('proposal-create', 'proposal-edit')
                    <button class="btn btn-sm btn-primary mr-2" type="submit" onclick="sendData(this)"
                        data-id="{{ $proposal->id }}"><i class="fas fa-solid fa-envelope pr-2"></i>Send</button>
                @endcan
            @endif
        @endif --}}
        @can('proposal-create', 'proposal-edit')
            {{-- <button class="btn btn-sm btn-primary mr-2" type="submit" onclick="saveAsTemp(this)"
                data-id="{{ $proposal->id }}"><i class="fas fa-table-list pr-2"></i>Save as template</button> --}}
            @if ($proposal->client_id == (int) getSetting('demo_client')->value)
            <div class="alert alert-warning alert-sm m-0 py-1 mr-2 demo-client" role="alert">You are using <strong>Demo Client</strong> please <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#clientSetupModal">Update Client</button> and continew</div>
            @endif
            <button class="btn btn-sm btn-primary mr-2" type="button" data-toggle="collapse"
                data-target="#settingbarMenu"aria-expanded="false" aria-controls="settingbarMenu" > {{--  @if ($proposal->client_id == (int) getSetting('demo_client')->value) disabled @endif --}}
                <i class="fas fa-solid fa-gear mr-1"></i> Settings
            </button>
        @endcan

        <a class="btn btn-sm btn-primary" href="{{ session('proposal_back_url', route('users.index')) }}"><i class="fas fa-arrow-left pr-2"></i>back</a>
    </div>
</nav>
