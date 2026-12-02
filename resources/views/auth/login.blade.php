<x-guest-layout>
    <!-- Centered Registration Success Popup Modal -->
    @if (session('registered_success'))
        <div id="register-success-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs px-4">
            <div class="w-full max-w-sm rounded-2xl bg-slate-50 border border-slate-200 p-6 text-center shadow-2xl transform transition-all">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <h3 class="text-lg font-extrabold tracking-wide text-slate-900 uppercase">
                    Registered Successfully!
                </h3>
                <p class="mt-2 text-sm text-slate-600">
                    Your ClinicCare account has been created. You can now sign in using your email and password.
                </p>
                <button
                    type="button"
                    onclick="document.getElementById('register-success-modal').remove()"
                    class="mt-5 w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition"
                >
                    Continue to Login
                </button>
            </div>
        </div>
    @endif

    <!-- Session Status (for password resets, etc.) -->
    @if (session('status') && !session('registered_success'))
        <div class="mb-4 rounded-xl bg-blue-50 border border-blue-200 px-4 py-3 text-xs font-medium text-blue-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-5 text-center">
        <h1 class="text-xl font-bold text-slate-900">Welcome Back</h1>
        <p class="text-xs text-slate-500 mt-1">Select your portal role and sign in to continue</p>
    </div>

    <!-- Role Selection Tabs (Unified ClinicCare Blue) -->
    <div class="mb-6 grid grid-cols-2 gap-2.5 rounded-xl bg-slate-200/70 p-1.5">
        <button
            type="button"
            id="tab-patient"
            onclick="selectRole('patient')"
            class="rounded-lg py-2.5 px-3 text-xs font-bold transition-all bg-blue-600 text-white shadow-sm"
        >
            Patient / User Login
        </button>
        <button
            type="button"
            id="tab-admin"
            onclick="selectRole('admin')"
            class="rounded-lg py-2.5 px-3 text-xs font-bold transition-all text-slate-600 hover:text-slate-900"
        >
            Admin / Staff Login
        </button>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Hidden Input for Selected Role -->
        <input type="hidden" name="role" id="selected_role" value="patient">

        <!-- Email Address (Reusable Input Component) -->
        <x-form-input
            name="email"
            label="Email Address"
            type="email"
            placeholder="name@example.com"
            :required="true"
            :autofocus="true"
            autocomplete="username"
        />

        <!-- Password with Forgot Password placed right beside the field label -->
        <x-form-input
            name="password"
            label="Password"
            type="password"
            placeholder="••••••••"
            :required="true"
            autocomplete="current-password"
        >
            <x-slot:labelRight>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                        Forgot password?
                    </a>
                @endif
            </x-slot:labelRight>
        </x-form-input>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-xs font-medium text-slate-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            id="login-submit-btn"
            class="w-full rounded-xl bg-blue-600 py-2.5 px-4 text-sm font-bold text-white shadow-md shadow-blue-600/20 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 transition"
        >
            Log in as Patient
        </button>

        @if (Route::has('register'))
            <p class="pt-2 text-center text-xs text-slate-600">
                Don't have a patient account?
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-800 hover:underline">
                    Create an account
                </a>
            </p>
        @endif
    </form>

    <!-- Interactive Tab Switcher Script (Both roles use unified blue) -->
    <script>
        function selectRole(role) {
            document.getElementById('selected_role').value = role;

            const btnPatient = document.getElementById('tab-patient');
            const btnAdmin = document.getElementById('tab-admin');
            const submitBtn = document.getElementById('login-submit-btn');

            const activeClass = 'rounded-lg py-2.5 px-3 text-xs font-bold transition-all bg-blue-600 text-white shadow-sm';
            const inactiveClass = 'rounded-lg py-2.5 px-3 text-xs font-bold transition-all text-slate-600 hover:text-slate-900';

            if (role === 'patient') {
                btnPatient.className = activeClass;
                btnAdmin.className = inactiveClass;
                submitBtn.textContent = 'Log in as Patient';
            } else {
                btnAdmin.className = activeClass;
                btnPatient.className = inactiveClass;
                submitBtn.textContent = 'Log in as Admin / Staff';
            }
        }
    </script>
</x-guest-layout>