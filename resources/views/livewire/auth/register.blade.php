<div>
    <form wire:submit="register">
        {{-- Name --}}
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email Address --}}
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Roll Number / Branch / Year --}}
        <div class="mt-4 grid grid-cols-3 gap-3">
            <div>
                <x-input-label for="roll_number" :value="__('Roll No.')" />
                <x-text-input wire:model="roll_number" id="roll_number" class="block mt-1 w-full" type="text" name="roll_number" required />
                <x-input-error :messages="$errors->get('roll_number')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="branch" :value="__('Branch')" />
                <x-text-input wire:model="branch" id="branch" class="block mt-1 w-full" type="text" name="branch" required />
                <x-input-error :messages="$errors->get('branch')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="year" :value="__('Year')" />
                <x-text-input wire:model="year" id="year" class="block mt-1 w-full" type="text" name="year" required placeholder="e.g. 3rd" />
                <x-input-error :messages="$errors->get('year')" class="mt-2" />
            </div>
        </div>

        {{-- Password --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md" href="{{ route('login', ['role' => 'student']) }}" wire:navigate>
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</div>
