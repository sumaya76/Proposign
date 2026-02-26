<div class="modal fade" id="email-verify" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="login-register-border" id="loginbox">
                    <div class="login-register-content">
                        <div class="login-register-title mb-20">
                            <h2>Login</h2>
                        </div>
                        <div class="login-register-style login-register-pr">
                            <form id="email-otp-verify" action="{{ route('register.email.verify') }}" method="post">
                                @csrf
                                <input type="hidden" name="user_id">
                                <div class="mb-3 text-center">
                                    <label for="otp" class="form-label">Enter 6-Digit OTP</label>
                                    <input type="text" name="code" id="otp" maxlength="6" pattern="\d{6}" required
                                           class="form-control text-center mx-auto @error('code') is-invalid @enderror" style="max-width: 200px;">
                                    @error('code')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>
                                <div class="btn-style-3 mt-15">
                                    <button class="btn" type="button" onclick="submitOtpVerify()">Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="modal-footer">
          <button type="button" class="modal-btn-two" data-bs-dismiss="modal">Close</button>
          <button type="button" class="  modal-btn-two">Save changes</button>
       </div> -->
        </div>
    </div>
</div>
