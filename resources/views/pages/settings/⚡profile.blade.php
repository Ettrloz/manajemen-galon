<?php

use App\Support\ProfileValidation;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::settings')] #[Title('Pengaturan Profil')] class extends Component
{
    public string $nama = '';

    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();

        $this->nama = $user->nama ?? '';
        $this->email = $user->email ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $this->email = Str::lower($this->email);

        $validated = $this->validate(app(ProfileValidation::class)->rules($user->id));

        $user->fill($validated);
        $user->save();

        Flux::toast(variant: 'success', text: 'Profil diperbarui.');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">Pengaturan Profil</flux:heading>

    <x-pages::settings.layout heading="Profil" subheading="Perbarui nama dan identitas masuk Anda">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="nama" label="Nama" type="text" required autofocus autocomplete="name" />

            <flux:input wire:model="email" label="Email" type="email" required autocomplete="email" />

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        Simpan
                    </flux:button>
                </div>

            </div>
        </form>

        <livewire:pages::settings.delete-user-form />
    </x-pages::settings.layout>
</section>