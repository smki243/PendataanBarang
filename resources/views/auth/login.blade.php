<x-guest-layout>
    <div style="font-family:Arial, sans-serif; background:#f4f6f8; padding:40px 0; min-height:100vh;">
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td align="center">

                    <table width="500" cellpadding="20" cellspacing="0"
                        style="background:#ffffff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">

                        {{-- HEADER --}}
                        <tr>
                            <td style="background:#2f80ed; color:#fff; text-align:center; border-radius:8px 8px 0 0;">
                                <h3 style="margin:0;">Login User</h3>
                            </td>
                        </tr>

                        {{-- BODY --}}
                        <tr>
                            <td>

                                <!-- Session Status -->
                                <x-auth-session-status class="mb-4" :status="session('status')" />

                                <!-- Validation Errors -->
                                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <!-- Email -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="email" :value="__('Email')" />
                                        <x-input id="email" class="block mt-1 w-full"
                                            type="email" name="email"
                                            :value="old('email')" required autofocus />
                                    </div>

                                    <!-- Password -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="password" :value="__('Password')" />
                                        <x-input id="password" class="block mt-1 w-full"
                                            type="password" name="password"
                                            required autocomplete="current-password" />
                                    </div>

                                    <!-- Remember Me -->
                                    <div style="margin-bottom:15px;">
                                        <label for="remember_me" class="inline-flex items-center">
                                            <input id="remember_me" type="checkbox"
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm"
                                                name="remember">
                                            <span class="ml-2 text-sm text-gray-600">Remember me</span>
                                        </label>
                                    </div>

                                    <!-- CAPTCHA -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="captcha" :value="__('Security Code')" />

                                        <div style="display:flex; align-items:center; margin-bottom:8px;">
                                            <div id="captcha-image">
                                                {!! captcha_img() !!}
                                            </div>
                                            <button type="button"
                                                style="margin-left:10px; font-size:12px; color:#2f80ed; text-decoration:underline; background:none; border:none; cursor:pointer;"
                                                onclick="refreshCaptcha()">
                                                Refresh Code
                                            </button>
                                        </div>

                                        <x-input id="captcha" class="block mt-1 w-full"
                                            type="text" name="captcha"
                                            required autocomplete="off"
                                            placeholder="Masukan kode di atas" />

                                        <small style="color:#888; font-size:12px;">
                                            Contoh: 1cab7, a3f9b
                                        </small>
                                    </div>


                                    <!-- ACTION -->
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                                        @if (Route::has('register'))
                                            <a href="{{ route('register') }}"
                                                style="font-size:13px; color:#666; text-decoration:underline;">
                                                Belum punya akun?
                                            </a>
                                        @endif
                                    <!-- ACTION -->
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}"
                                                style="font-size:13px; color:#666; text-decoration:underline;">
                                                Forgot your password?
                                            </a>
                                        @endif

                                        <x-button>
                                            Log in
                                        </x-button>
                                    </div>
                                </form>

                                {{-- LOGIN GOOGLE --}}
                                <div style="margin-top:20px; text-align:center;">
                                    <a href="{{ url('/auth/google') }}"
                                        style="display:block; background:#db4437; color:#fff; padding:10px; border-radius:5px; text-decoration:none;">
                                        Login dengan Google
                                    </a>
                                </div>

                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>
    </div>
    {{-- SCRIPT CAPTCHA --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function refreshCaptcha() {
            $.ajax({
                url: "{{ route('refresh.captcha') }}",
                type: 'GET',
                success: function(data) {
                    $('#captcha-image').html(data.captcha);
                    $('#captcha').val('');
                }
            });
        }
    </script>    
    // Refresh captcha jika ada error 
    @if($errors->has('captcha'))
        refreshCaptcha();
    @endif
</script>
</x-guest-layout>
