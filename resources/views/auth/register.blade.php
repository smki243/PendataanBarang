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
                                <h3 style="margin:0;">Registrasi User</h3>
                            </td>
                        </tr>

                        {{-- BODY --}}
                        <tr>
                            <td>

                                <!-- Validation Errors -->
                                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <!-- Name -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="name" :value="__('Name')" />
                                        <x-input id="name" class="block mt-1 w-full"
                                            type="text" name="name"
                                            :value="old('name')" required autofocus />
                                    </div>

                                    <!-- Email -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="email" :value="__('Email')" />
                                        <x-input id="email" class="block mt-1 w-full"
                                            type="email" name="email"
                                            :value="old('email')" required />
                                    </div>

                                    <!-- Password -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="password" :value="__('Password')" />
                                        <x-input id="password" class="block mt-1 w-full"
                                            type="password" name="password"
                                            required autocomplete="new-password" />
                                    </div>

                                    <!-- Confirm Password -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="password_confirmation" :value="__('Confirm Password')" />
                                        <x-input id="password_confirmation" class="block mt-1 w-full"
                                            type="password" name="password_confirmation" required />
                                    </div>

                                    <!-- ACTION -->
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                                        <a href="{{ route('login') }}"
                                            style="font-size:13px; color:#666; text-decoration:underline;">
                                            Already registered?
                                        </a>

                                        <x-button>
                                            Register
                                        </x-button>
                                    </div>
                                </form>

                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>
    </div>
</x-guest-layout>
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
                                <h3 style="margin:0;">Registrasi User</h3>
                            </td>
                        </tr>

                        {{-- BODY --}}
                        <tr>
                            <td>

                                <!-- Validation Errors -->
                                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <!-- Name -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="name" :value="__('Name')" />
                                        <x-input id="name" class="block mt-1 w-full"
                                            type="text" name="name"
                                            :value="old('name')" required autofocus />
                                    </div>

                                    <!-- Email -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="email" :value="__('Email')" />
                                        <x-input id="email" class="block mt-1 w-full"
                                            type="email" name="email"
                                            :value="old('email')" required />
                                    </div>

                                    <!-- Password -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="password" :value="__('Password')" />
                                        <x-input id="password" class="block mt-1 w-full"
                                            type="password" name="password"
                                            required autocomplete="new-password" />
                                    </div>

                                    <!-- Confirm Password -->
                                    <div style="margin-bottom:15px;">
                                        <x-label for="password_confirmation" :value="__('Confirm Password')" />
                                        <x-input id="password_confirmation" class="block mt-1 w-full"
                                            type="password" name="password_confirmation" required />
                                    </div>

                                    <!-- ACTION -->
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                                        <a href="{{ route('login') }}"
                                            style="font-size:13px; color:#666; text-decoration:underline;">
                                            Already registered?
                                        </a>

                                        <x-button>
                                            Register
                                        </x-button>
                                    </div>
                                </form>

                            </td>
                        </tr>

                    </table>

                </td>
            </tr>
        </table>
    </div>
</x-guest-layout>
