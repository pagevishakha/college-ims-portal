@php
    $roleMeta = [
        'student' => ['label' => 'Student', 'color' => 'indigo'],
        'faculty' => ['label' => 'Faculty', 'color' => 'emerald'],
        'admin'   => ['label' => 'Admin', 'color' => 'slate'],
    ][$role] ?? ['label' => 'Portal', 'color' => 'indigo'];
@endphp

<div>
    @if ($role !== '')
        <div class="mb-6 flex items-center justify-center">
            <span class="rounded-full bg-{{ $roleMeta['color'] }}-50 px-4 py-1.5 text-sm font-semibold text-{{ $roleMeta['color'] }}-700 ring-1 ring-{{ $roleMeta['color'] }}-200">
                {{ $roleMeta['label'] }} Login
            </span>
        </div>
    @endif

    <div class="mb-4 text-sm text-gray-600">
        {{ session('status') }}
    </div>

    <form wire:submit="login" class="space-y-5" x-data x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="remember" id="remember" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between">
            @if ($role === 'student' || $role === '')
                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('register') }}" wire:navigate>
                    {{ __('Register as a student') }}
                </a>
            @else
                <span class="text-sm text-gray-500">{{ __('Accounts are created by an Admin') }}</span>
            @endif

            <x-primary-button class="transition hover:scale-[1.03]">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <div class="text-center pt-2">
            <a href="{{ route('welcome') }}" wire:navigate class="text-xs text-gray-400 hover:text-gray-600">&larr; Back to portal selection</a>
        </div>
    </form>
</div>
