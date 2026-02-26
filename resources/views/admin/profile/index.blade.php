@extends('admin.layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4 border-bottom">
            <h1 class="h3 mb-0 text-gray-800">Profile</h1>
        </div>

        {{-- Alert Messages --}}
        @include('admin.common.alert')

        {{-- Page Content --}}
        <div class="row">
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    <img class="rounded-circle mt-5" width="150px" src="{{ getAvatar() }}">
                    <span class="font-weight-bold">{{ auth()->user()->full_name }}</span>
                    <span class="text-black-50"><i>Role:
                            {{ auth()->user()->roles
                                ? auth()->user()->roles->pluck('name')->first()
                                : 'N/A' }}</i></span>
                    <span class="text-black-50">{{ auth()->user()->email }}</span>
                </div>
            </div>
            <div class="col-md-9 border-right">
                {{-- Application Settings --}}
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Application Settings</h4>
                    </div>
                    <form action="{{ route('super-admin.profile.settings.update') }}" method="POST">
                        @csrf
                        <div class="row mt-2">
                            <div class="col-md-6 mb-3">
                                <label class="labels">Application Name</label>
                                <input type="text" class="form-control @error('app_name') is-invalid @enderror" name="app_name" placeholder="Enter Application Name" value="{{ old('app_name') ? old('app_name') : $settings->where('name', 'app-name')->first()->value }}">
                                @error('app_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="labels">Currency</label>
                                <select class="form-select @error('currency') is-invalid @enderror" name="currency">
                                    <option value="$" {{ $settings->where('name', 'currency')->first()->value == '$' ? 'selected' : '' }}>($) USD</option>
                                    <option value="€" {{ $settings->where('name', 'currency')->first()->value == '€' ? 'selected' : '' }}>(€) EUR</option>
                                    <option value="£" {{ $settings->where('name', 'currency')->first()->value == '£' ? 'selected' : '' }}>(£) GBP</option>
                                </select>
                                @error('currency')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="labels">Currency Position</label>
                                <select class="form-select @error('currency_position') is-invalid @enderror" name="currency_position">
                                    <option value="left" {{ $settings->where('name', 'currency_position')->first()->value == 'left' ? 'selected' : '' }}>Left</option>
                                    <option value="right" {{ $settings->where('name', 'currency_position')->first()->value == 'right' ? 'selected' : '' }}>Right</option>
                                </select>
                                @error('currency_position')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="labels">Default Plan</label>
                                <select class="form-select @error('default_plan') is-invalid @enderror" name="default_plan">
                                    @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ $settings->where('name', 'default_plan')->first()->value == $plan->id ? 'selected' : '' }}>{{ $plan->title }}</option>
                                    @endforeach
                                </select>
                                @error('default_plan')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="hidden" id="logo_baseImage" name="logo_baseImage" value="" />
                                    <input type="file" name="logo" onchange="fileDetailsCrop(this)" data-size="180x110" data-ratio="1.8/1.1" id="logo-image" class="image pt-1 form-control d-none" accept="image/*">
                                    <label class="btn btn-sm btn-primary rounded m-0" for="logo-image"><i class="fas fa-image pr-2"></i> Select Logo<label>
                                </div>
                                <div class="border rounded d-flex justify-content-center align-items-center" id="logo_preview" style="height: 150px; background-color: #ececec;">
                                    @if (getSetting('app-logo') != null && getSetting('app-logo')->value != "")
                                    <img class="border p-3" src="{{ asset(getSetting('app-logo')->value) }}" height="75%"/>
                                    @else
                                    <label class="rounded m-0" id="noimage">No Image</label>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="hidden" id="favicon_baseImage" name="favicon_baseImage" value="" />
                                    <input type="file" name="favicon" onchange="fileDetailsCrop(this)" data-size="100x100" data-ratio="1/1" id="favicon-image" class="image pt-1 form-control d-none" accept="image/*">
                                    <label class="btn btn-sm btn-primary rounded m-0" for="favicon-image"><i class="fas fa-image pr-2"></i> Select Favicon<label>
                                </div>
                                <div class="border rounded d-flex justify-content-center align-items-center" id="favicon_preview" style="height: 150px; background-color: #ececec;">
                                    @if (getSetting('app-favicon') != null && getSetting('app-favicon')->value != "")
                                    <img class="border p-3" src="{{ asset(getSetting('app-favicon')->value) }}" />
                                    @else
                                    <label class="rounded m-0" id="noimage">No Image</label>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="labels">Default Client</label>
                                <select class="form-control form-control-user @error('demo_client') is-invalid @enderror" name="demo_client">
                                    <option value="" selected disabled>Select a client</option>
                                    @foreach (getClientsForProposal() as $client)
                                        <option value="{{ $client->userInfo->id }}" @if ($client->userInfo->id == (int)getSetting('demo_client')->value) selected @endif>{{ $client->userInfo->fullName }}</option>
                                    @endforeach
                                </select>
                                @error('demo_client')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="labels">Received Email</label>
                                <input type="text" class="form-control @error('received_email') is-invalid @enderror" name="received_email" placeholder="Enter Application Name" value="{{ old('received_email') ? old('received_email') : $settings->where('name', 'received_email')->first()->value }}">
                                @error('received_email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-5 text-end">
                            <button class="btn btn-primary profile-button" type="submit">Update Settings</button>
                        </div>
                    </form>
                </div>
                <hr>
                {{-- Profile --}}
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Profile</h4>
                    </div>
                    <form action="{{ route('super-admin.profile.update') }}" method="POST">
                        @csrf
                        <div class="row mt-2">
                            <div class="col-md-6 mb-3">
                                <label class="labels">First Name</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                    name="first_name" placeholder="First Name"
                                    value="{{ old('first_name') ? old('first_name') : auth()->user()->first_name }}">

                                @error('first_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="labels">Last Name</label>
                                <input type="text" name="last_name"
                                    class="form-control @error('last_name') is-invalid @enderror"
                                    value="{{ old('last_name') ? old('last_name') : auth()->user()->last_name }}"
                                    placeholder="Last Name">

                                @error('last_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="labels">Mobile Number</label>
                                <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" name="mobile_number" value="{{ old('mobile_number') ? old('mobile_number') : auth()->user()->mobile_number }}" placeholder="Mobile Number">
                                @error('mobile_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- <div class="col-md-6 mb-4">
                            </div> --}}
                            {{-- <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="hidden" id="logo_baseImage" name="logo_baseImage" value="" />
                                    <input type="file" name="logo" onchange="fileDetailsCrop(this)" data-size="100x80" data-ratio="5/4" id="logo-image" class="image pt-1 form-control d-none" accept="image/*">
                                    <label class="btn btn-sm btn-primary rounded m-0" for="logo-image"><i class="fas fa-image pr-2"></i> Select Logo<label>
                                </div>
                                <div class="border rounded d-flex justify-content-center align-items-center" id="logo_preview" style="height: 150px; background-color: #ececec;">
                                    @if (getSetting('app-logo') != null && getSetting('app-logo')->value != "")
                                    <img class="border p-3" src="{{ asset(getSetting('app-logo')->value) }}" height="75%"/>
                                    @else
                                    <label class="rounded m-0" id="noimage">No Image</label>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type="hidden" id="favicon_baseImage" name="favicon_baseImage" value="" />
                                    <input type="file" name="favicon" onchange="fileDetailsCrop(this)" data-size="100x100" data-ratio="1/1" id="favicon-image" class="image pt-1 form-control d-none" accept="image/*">
                                    <label class="btn btn-sm btn-primary rounded m-0" for="favicon-image"><i class="fas fa-image pr-2"></i> Select Favicon<label>
                                </div>
                                <div class="border rounded d-flex justify-content-center align-items-center" id="favicon_preview" style="height: 150px; background-color: #ececec;">
                                    @if (getSetting('app-favicon') != null && getSetting('app-favicon')->value != "")
                                    <img class="border p-3" src="{{ asset(getSetting('app-favicon')->value) }}" />
                                    @else
                                    <label class="rounded m-0" id="noimage">No Image</label>
                                    @endif
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="imageUpload" class="form-label">Favicon</label>
                                    <input class="form-control" type="file" id="imageUpload" accept="image/*">
                                </div>
                                <input type="hidden" class="form-control" id="baseImage" name="proposal_image" value="" />
                                <img id="imagePreview" class="border p-3" src="{{ getSetting('proposal-logo')->value }}" alt="No Image Found" style="max-width: 50%; height: auto;" />
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="appImageUpload" class="form-label">App Logo</label>
                                    <input class="form-control" type="file" id="appImageUpload" accept="image/*">
                                </div>
                                <input type="hidden" class="form-control" id="baseAppImage" name="app_image" value="" />
                                <img id="appImagePreview" class="border p-3" src="{{ getSetting('app-logo')->value }}" alt="No Image Found" style="max-width: 50%; height: auto;" />
                            </div> --}}
                        </div>
                        <div class="mt-5 text-end">
                            <button class="btn btn-primary profile-button" type="submit">Update Profile</button>
                        </div>
                    </form>
                </div>
                <hr>
                {{-- Change Password --}}
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Change Password</h4>
                    </div>

                    <form action="{{ route('super-admin.profile.change-password') }}" method="POST">
                        @csrf
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="labels">Current Password</label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Current Password" required>
                                @error('current_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="labels">New Password</label>
                                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" required placeholder="New Password">
                                @error('new_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="labels">Confirm Password</label>
                                <input type="password" name="new_confirm_password" class="form-control @error('new_confirm_password') is-invalid @enderror" required placeholder="Confirm Password">
                                @error('new_confirm_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-5 text-center">
                            <button class="btn btn-success profile-button" type="submit">Change Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.getElementById('imageUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('baseImage').value = e.target.result;
            };
            reader.readAsDataURL(file); // Convert image file to base64 string
        }
    });
    document.getElementById('appImageUpload').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('appImagePreview').src = e.target.result;
                document.getElementById('baseAppImage').value = e.target.result;
            };
            reader.readAsDataURL(file); // Convert image file to base64 string
        }
    });
</script>
@endsection
