<div class="modal fade" id="purchase" tabindex="-1" role="dialog" aria-labelledby="purchaseExample" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="purchaseExample">Choose your payment method</h5>
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="purchase-form" class="row m-4" method="POST" action="{{ route('users.purchase') }}">
                    @csrf
                    <input type="hidden" name="plan_id" value="" />
                    <input type="hidden" name="plan_price" value="" />
                    <input type="hidden" name="currency" value="{{ getSetting('currency')->value }}" />

                    <div class="btn-group" role="group" aria-label="Payment Options">
                        <input type="radio" class="btn-check" name="payment_option" id="option1" value="1" checked>
                        <label class="btn btn-primary p-2" for="option1"><i class="fab fa-paypal fs-3 mr-2"></i> Pay with PayPal</label>

                        <input type="radio" class="btn-check" name="payment_option" id="option2" value="2">
                        <label class="btn btn-primary p-2" for="option2"><i class="fab fa-cc-stripe fs-3 mr-2"></i> Pay with Stripe</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success" onclick="document.getElementById('purchase-form').submit();">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>
