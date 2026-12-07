<x-filament-panels::page.simple>
    <div class="text-center mb-6">
        <h1 class="text-3xl font-extrabold tracking-tight text-white">
            Submitly
        </h1>
        <p class="text-gray-400 mt-1">Sign in to your account</p>
    </div>

    <form wire:submit.prevent="authenticate" class="space-y-6">
        {{ $this->form }}

        {{-- تم إبقاء "Remember me" فقط في هذا القسم --}}
        <div class="flex items-center justify-between text-sm">
            <div>
                {{ $this->remember }}
            </div>

            {{-- تم حذف رابط "Forgot password?" من هنا --}}
        </div>

        <x-filament::button
            type="submit"
            class="w-full py-3 text-base font-semibold"
        >
            Sign in
        </x-filament::button>

        {{-- المكان الجديد لرابط "Forgot password?" تحت الزر وموسَّط --}}
        <div class="text-center pt-4"> 
            <a
                href="{{ route('filament.admin.auth.password.request') }}"
                class="text-primary-500 hover:underline font-medium"
            >
                Forgot password?
            </a>
        </div>
    </form>
</x-filament-panels::page.simple>