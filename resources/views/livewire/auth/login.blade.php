<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <x-passkey-verify />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Log in') }}
                </flux:button>
            </div>
             <div class="flex items-center justify-end">
                 <a
     href="{{ route('customer.dashboard') }}"
    wire:navigate
    class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-[#F0F1F4] px-5 text-sm font-medium text-[#242528] hover:bg-[#E5E7EB]"
>
 Masuk sebagai Customer (Demo)
</a>
             </div>
             <div class="flex items-center justify-end">
                 <a
                     href="{{ route('admin.dashboard') }}"
                     wire:navigate
                     class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-[#F4F7EC] px-5 text-sm font-medium text-[#242528] hover:bg-[#D7E4B8]"
                 >
                     Masuk sebagai Admin (Demo)
                 </a>
             </div>
         </form>

        <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Don\'t have an account?') }}</span>
            <flux:link :href="route('register')" wire:navigate>{{ __('Sign up') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
