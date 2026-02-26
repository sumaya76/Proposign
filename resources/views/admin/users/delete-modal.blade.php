<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalExample"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalExample">Are you Sure You wanted to Delete?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Delete" below if you want to delete User!.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger" href="#"
                    onclick="event.preventDefault(); document.getElementById('user-delete-form').submit();">
                    Delete
                </a>
                <form id="user-delete-form" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" id="modal_delete_user_id" name="user_id">
                </form>



            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="planAssignModal" tabindex="-1" role="dialog" aria-labelledby="planAssignExample"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post" action="{{ route('super-admin.userplansubmit') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="planAssignExample">Which plan do you want?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="modal_user_id">

                    <select name="assignplan" id="" class="form-control">

                        <option value="">Select a plan</option>
                        @foreach ($plans as $item)
                            <option value="{{ $item->id }}">{{ $item->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
