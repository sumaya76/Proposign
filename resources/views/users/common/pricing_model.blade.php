<div class="modal fade" id="pricingModal" onchange="getCropper()" tabindex="-1" role="dialog" ria-labelledby="modalLabel"
    aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Plans</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body m-0">
                @include('common.sections.pricing-user')
            </div>
            {{-- <div class="modal-footer"> --}}
            {{-- <button type="reset" class="btn btn-label-secondary" data-dismiss="modal"
                    aria-label="Close">Cancel</button>
                <button type="button" name="baseImage0" value="ImageView0" class="btn btn-primary"
                    id="crop">Crop</button> --}}
            {{-- </div> --}}
        </div>
    </div>
</div>
