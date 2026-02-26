<div class="modal fade" id="addTemplateModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Add Templates in <strong id="cat-name"></strong></h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="template-add-form" method="POST" action="{{ route('super-admin.template.add') }}"
                    style="max-height: 450px; overflow: scroll;">
                    @csrf
                    <input type="hidden" name="cat_id">
                    <div class="row m-0" id="proposals-add-view"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success" onclick="document.getElementById('template-add-form').submit();">
                    Save
                </button>
            </div>
        </div>
    </div>
</div>
