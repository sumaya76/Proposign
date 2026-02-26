<div class="modal fade" id="teamEditModal" tabindex="-1" role="dialog" aria-labelledby="teamEditModalExample" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teamEditModalExample">Edit team member</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="team-edit-form" class="row" method="POST" action="{{ route('users.team.update') }}">
                    @csrf
                    <input type="hidden" name="id" name="id" value="">
                    <div class="col-md-8 mb-4">
                        <div class="input-group ">
                            <input type="text" class="form-control" placeholder="Search user, enter user uid"
                                name="find_team" aria-describedby="button-find-team" value="{{ old('find_team') }}">
                            <button class="btn btn-secondary text-white" type="button"
                                onclick="editTeamSearch()" id="button-find-team">Search and view</button>
                        </div>
                        @error('find_team')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-4">
                        <select class="form-control form-control-user @error('type') is-invalid @enderror"
                            name="type">
                            <option value="" selected disabled>Select member type</option>
                            <option value="1" {{ old('type') == "1" ? 'selected' : '' }}>Reviewer</option>
                            <option value="2" {{ old('type') == "2" ? 'selected' : '' }}>Witness</option>
                        </select>
                        @error('type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <table class="table table-hover">
                            <tr>
                                <th class="align-middle" scope="row">Name</th>
                                <td class="align-middle"> : </td>
                                <td class="align-middle" id="name">User name</td>
                                <td class="align-middle table-active w-25" rowspan="4">
                                    <div class="card p-2">
                                        <img id="user-image" src="{{ asset('admin/img/undraw_profile.svg') }}" alt="">
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th class="align-middle" scope="row">Email</th>
                                <td class="align-middle"> : </td>
                                <td class="align-middle" id="email">User email</td>
                            </tr>
                            <tr>
                                <th class="align-middle" scope="row">Phone</th>
                                <td class="align-middle"> : </td>
                                <td class="align-middle" id="phone">User phone number</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success" onclick="event.preventDefault(); document.getElementById('team-edit-form').submit();">Update</button>
            </div>
        </div>
    </div>
</div>
