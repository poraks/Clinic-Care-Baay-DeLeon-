<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-xl font-bold text-slate-900">Create Patient Account</h1>
        <p class="text-xs text-slate-500 mt-1">Register to schedule appointments and view prescriptions</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Full Name -->
        <x-form-input
            name="name"
            label="Full Name"
            type="text"
            placeholder="Juan Dela Cruz"
            :required="true"
            :autofocus="true"
            autocomplete="name"
        />

        <!-- Email Address -->
        <x-form-input
            name="email"
            label="Email Address"
            type="email"
            placeholder="patient@example.com"
            :required="true"
            autocomplete="username"
        />

        <!-- Password -->
        <x-form-input
            name="password"
            label="Password"
            type="password"
            placeholder="Minimum 8 characters"
            :required="true"
            autocomplete="new-password"
        />

        <!-- Confirm Password -->
        <x-form-input
            name="password_confirmation"
            label="Confirm Password"
            type="password"
            placeholder="Re-enter your password"
            :required="true"
            autocomplete="new-password"
        />

        <button
            type="submit"
            class="w-full mt-2 rounded-xl bg-blue-600 py-2.5 px-4 text-sm font-bold text-white shadow-md shadow-blue-600/20 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 transition"
        >
            Register Account
        </button>

        <p class="pt-2 text-center text-xs text-slate-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-800 hover:underline">
                Sign in here
            </a>
        </p>
    </form>
</x-guest-layout>