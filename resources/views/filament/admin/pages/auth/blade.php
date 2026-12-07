<x-filament::auth-page>
    <x-filament::auth-card>

        {{-- الفورم --}}
        {{ $this->form }}

        {{-- تحت بوكس الباسورد: Remember يسار + Forgot يمين --}}
        <div class="mt-3 flex items-center justify-between text-sm">
            <div class="fi-remember-wrap">
                {{ $this->remember }}
            </div>

            <a
                href="{{ route('filament.admin.auth.password.request') }}"
                class="fi-forgot-link text-primary-500 hover:text-primary-400 font-medium hover:underline"
            >
                Forgot password?
            </a>
        </div>

        <x-filament::button type="submit" class="w-full mt-6">
            Sign in
        </x-filament::button>

    </x-filament::auth-card>
</x-filament::auth-page>
