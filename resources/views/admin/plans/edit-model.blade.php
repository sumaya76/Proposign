<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalExample" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalExample">Update claint</h5>
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="plan-edit-form" class="row" method="POST" action="{{ route('super-admin.plan.update') }}">
                    @csrf
                    <input type="hidden" name="id" name="id" value="">
                    <div class="col-md-6 mb-3">
                        <label>Title <span style="color:red;">*</span></label>
                        <input type="text"
                            class="form-control form-control-user @error('title') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your plan title" name="title"
                            value="{{ old('title') }}">

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Price <span style="color:red;">*</span></label>
                        <input type="number"
                            class="form-control form-control-user @error('price') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your plan price" name="price"
                            value="{{ old('price') }}">

                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Discount</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control form-control-user @error('discount') is-invalid @enderror"
                            id="exampleFirstName" placeholder="0" name="discount"
                            value="{{ old('discount') }}">
                            <span class="input-group-text">%</span>
                        </div>
                        @error('discount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Duration <span style="color:red;">*</span></label>
                        <select class="form-control form-control-user @error('validation') is-invalid @enderror"
                            name="validation">
                            <option value="" selected>Please select duration validity</option>
                            <option value="1">Monthly</option>
                            <option value="2">Yearly</option>
                        </select>
                        @error('validation')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Max Client <span style="color:red;">*</span></label>
                        <input type="number"
                            class="form-control form-control-user @error('max_client') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your plan max client" name="max_client"
                            value="{{ old('max_client') }}">
                        @error('max_client')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Max Proposal <span style="color:red;">*</span></label>
                        <input type="number"
                            class="form-control form-control-user @error('max_proposal') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your plan max proposal" name="max_proposal"
                            value="{{ old('max_proposal') }}">
                        @error('max_proposal')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Max Template <span style="color:red;">*</span></label>
                        <input type="number"
                            class="form-control form-control-user @error('max_template') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your plan max template" name="max_template"
                            value="{{ old('max_template') }}">
                        @error('max_template')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea rows="5" class="form-control form-control-user @error('description') is-invalid @enderror"
                            id="exampleFirstName" placeholder="Enter your plan description" name="description">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Select featured --}}
                    <div class="col-md-6 mb-3">
                        <label>Featured</label>
                        <select class="form-control form-control-user @error('featured') is-invalid @enderror"
                            name="featured">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('featured')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- Select status --}}
                    <div class="col-md-6 mb-3">
                        <label>Status</label>
                        <select class="form-control form-control-user @error('status') is-invalid @enderror"
                            name="status">
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <fieldset class="border rounded p-3 mb-4">
                            <legend class="border rounded w-auto px-3 float-none fs-5">Plan Items</legend>
                            <div id="plan-edit-items">
                                @if (old('items'))
                                    @foreach (old('items') as $key => $item)
                                        <div class="row mb-3" id="item-{{ $key }}">
                                            <div class="col-md-4">
                                                <input type="text"
                                                    class="form-control form-control-user @error('items.' . $key . '.title') is-invalid @enderror"
                                                    placeholder="Item title" name="items[{{ $key }}][title]"
                                                    value="{{ old('items.' . $key . '.title') }}">
                                                @error('items.' . $key . '.title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text"
                                                    class="form-control form-control-user @error('items.' . $key . '.sub_title') is-invalid @enderror"
                                                    placeholder="Item sub title"
                                                    name="items[{{ $key }}][sub_title]"
                                                    value="{{ old('items.' . $key . '.sub_title') }}">
                                                @error('items.' . $key . '.sub_title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-3">
                                                <select
                                                    class="form-control form-control-user @error('items.' . $key . '.status') is-invalid @enderror"
                                                    name="items[{{ $key }}][status]">
                                                    <option value="1" selected>Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                                @error('items.' . $key . '.status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-1">
                                                <button class="btn btn-danger" type="button"
                                                    onclick="deletePlanItem(this)" for="#item-{{ $key }}"><i
                                                        class="fa-solid fa-trash"></i></button>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-success" onclick="addPlanItem(this)" for="#plan-edit-items"
                                    type="button"><i class="fa-solid fa-add"></i> Add
                                    Item</button>
                            </div>
                        </fieldset>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success"
                    onclick="event.preventDefault(); document.getElementById('plan-edit-form').submit();">Update</button>
            </div>
        </div>
    </div>
</div>
