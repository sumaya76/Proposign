<div class="modal fade" id="login" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                            <p>Welcome back! Please enter your username and password to login. </p>
                        </div>
                        @if (session('verify_success'))
                            <div class="alert alert-success mb-3">
                                <i class="fas fa-check-circle"></i> {{ session('verify_success') }}
                            </div>
                        @endif
                        <div class="login-register-style login-register-pr">
                            <form action="{{ route('login') }}" method="post">
                                @csrf
                                <input type="hidden" name="template_data_id" id="template_data_id" value="">
                                <!-- Hidden field -->
                                <div class="login-register-input">
                                    <input type="email" class="input @error('email') is-invalid @enderror"
                                        name="email" value="{{ session('auto_login_email') ?? old('email') }}"
                                        required placeholder="Enter Email Address" id="email">
                                    @error('email')
                                        <span class="invalid-feedback"
                                            role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>

                                <!-- Password Field with Eye Button -->
                                <div class="login-register-input" style="position: relative;">
                                    <input type="password" class="input @error('password') is-invalid @enderror"
                                        name="password" id="password" required placeholder="Password"
                                        value="{{ session('auto_login_password') }}">
                                    <span onclick="togglePassword('password', this)"
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"><i
                                            class="fa-solid fa-eye"></i></span>

                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="remember-me-btn">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <input id="checkbox" type="checkbox">
                                            <label for="checkbox">Remember me</label>
                                        </div>
                                        <div class="forgot">
                                            <a href="{{ route('password.request') }}" class="forgot-pass">Forgot
                                                password?</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn-style-3 mt-15">
                                    <button class="btn" type="submit">Login</button>
                                </div>
                                <div class="signup-link text-center mt-20">Don’t have any account? <a
                                        onClick="$('#loginbox').hide(); $('#signupbox').show()">Register now</a></div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="login-register-border" id="signupbox" style="display:none;">
                    <div class="login-register-content">
                        <div class="login-register-title mb-20">
                            <h2>Register</h2>

                            {{-- <div class="social-icon mt-3 mb-3">
                                <a href="javascript:void(0)">
                                    <i class="fab fa-google"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div> --}}

                            {{-- <p>
                                <span>or use your email for registration</span>
                            </p> --}}
                        </div>
                        <div class="login-register-style login-register-pr">
                            <form id="register-form" action="{{ route('register') }}" method="post">
                                @csrf
                                <div class="login-register-input">
                                    <input type="text" class="input @error('first_name') is-invalid @enderror"
                                        name="first_name" value="{{ old('first_name') }}" required
                                        placeholder="First Name">
                                    @error('first_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="login-register-input">
                                    <input type="text" class="input @error('last_name') is-invalid @enderror"
                                        name="last_name" value="{{ old('last_name') }}" required
                                        placeholder="Last Name">
                                    @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="login-register-input">
                                    <input type="email" class="input @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required
                                        placeholder="Email address">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <!-- Password Field with Eye Button -->
                                <div class="login-register-input" style="position: relative;">
                                    <input type="password" class="input @error('password') is-invalid @enderror"
                                        name="password" id="password-1" value="{{ old('password') }}" required
                                        placeholder="Password">
                                    <span onclick="togglePassword('password-1', this)"
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"><i
                                            class="fa-solid fa-eye"></i></span>

                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Confirm Password Field with Eye Button -->
                                <div class="login-register-input" style="position: relative;">
                                    <input type="password"
                                        class="input @error('password_confirmation') is-invalid @enderror"
                                        name="password_confirmation" id="password_confirmation"
                                        value="{{ old('password_confirmation') }}" required
                                        placeholder="Confirm Password">
                                    <span onclick="togglePassword('password_confirmation', this)"
                                        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"><i
                                            class="fa-solid fa-eye"></i></span>

                                    @error('password_confirmation')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mt-10 text-end">
                                    <input id="Accept" type="checkbox">
                                    <label for="Accept" class="color-1">Accept terms and conditions</label>
                                    <a href="{{ route('terms') }}">Terms</a>
                                </div>
                                <div class="btn-style-3 mt-15">
                                    <button class="btn" type="button" onclick="registerSubmit()">Submit</button>
                                    {{-- <button class="btn" type="submit">Submit</button> --}}
                                </div>
                                <div class="signup-link text-center mt-20">Alrady have a account? <a id="signinlink"
                                        href="#" onclick="$('#signupbox').hide(); $('#loginbox').show()">Login
                                        now</a>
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
