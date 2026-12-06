<x-layouts::auth :title="__('Регистрацмя')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Регистрация в MedLine')" :description="__('Заполните поля для регистрации')" />

        <!-- Session Status -->
        <!-- <x-auth-session-status class="text-center" :status="session('status')" /> -->

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Имя')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="given-name"
                
            />
            <flux:input
                name="middlename"
                :label="__('Отчество')"
                :value="old('middlename')"
                type="text"
                required
                autofocus
                autocomplete="additional-name"
                
            />
             <flux:input
                name="lastname"
                :label="__('Фамилия')"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="family-name"
                
            />
               
               <flux:input
                name="login"
                :label="__('Логин')"
                :value="old('login')"
                type="text"
                required
                autofocus
                autocomplete="username"
                
            />
             <flux:input
                name="tel"
                :label="__('Телефон')"
                :value="old('tel')"
                type="text"
                required
                autofocus
                autocomplete="tel"
                
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Повторите Пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Зарегистрироваться') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
