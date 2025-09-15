<x-guest-layout>
    <div class="auth-dark-theme">
        <div class="auth-card">
            <div class="auth-title">
                <h2>Sign In</h2>
                <p>Welcome back! Please sign in to your account</p>
            </div>

            <x-validation-errors class="validation-errors" />

            @session('status')
                <div class="status-message">
                    {{ $value }}
                </div>
            @endsession

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                    <input id="email" class="form-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" />
                </div>

                <div class="checkbox-group">
                    <label for="remember_me" class="checkbox-label">
                        <input type="checkbox" id="remember_me" name="remember" />
                        <span class="custom-checkbox"></span>
                        <span class="ms-2 text-sm">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="flex items-center justify-end mt-4">
                    @if (Route::has('password.request'))
                        <a class="auth-link" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <button type="submit" class="auth-button">
                    {{ __('Log in') }}
                </button>

                <div class="auth-links">
                    <a class="auth-link" href="{{ route('register') }}">
                        {{ __('Need an account?') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
