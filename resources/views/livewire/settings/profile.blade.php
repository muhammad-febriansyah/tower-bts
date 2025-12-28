<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';
    public ?string $no_hp = '';
    public ?string $area_kerja = '';
    public ?string $imei = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->no_hp = Auth::user()->no_hp ?? '';
        $this->area_kerja = Auth::user()->area_kerja ?? '';
        $this->imei = Auth::user()->imei ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],

            'no_hp' => ['nullable', 'string', 'max:255'],
            'area_kerja' => ['nullable', 'string', 'max:255'],
            'imei' => ['nullable', 'string', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="Profil" subheading="Perbarui informasi profil Anda">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            {{-- Personal Information --}}
            <div class="space-y-4">
                <flux:heading size="lg">Informasi Pribadi</flux:heading>

                <flux:input wire:model="name" label="Nama Lengkap" type="text" required autofocus autocomplete="name" />

                <div>
                    <flux:input wire:model="email" label="Email" type="email" required autocomplete="email" />

                    @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                        <div>
                            <flux:text class="mt-4">
                                {{ __('Your email address is unverified.') }}

                                <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                    {{ __('Click here to re-send the verification email.') }}
                                </flux:link>
                            </flux:text>

                            @if (session('status') === 'verification-link-sent')
                                <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </flux:text>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Contact & Work Information --}}
            <div class="space-y-4 border-t pt-6">
                <flux:heading size="lg">Informasi Kontak & Pekerjaan</flux:heading>

                <flux:input
                    wire:model="no_hp"
                    label="Nomor HP"
                    type="text"
                    placeholder="08123456789"
                    autocomplete="tel" />

                <flux:input
                    wire:model="area_kerja"
                    label="Area Kerja"
                    type="text"
                    placeholder="Masukkan area kerja Anda" />
            </div>

            {{-- Device Information --}}
            <div class="space-y-4 border-t pt-6">
                <flux:heading size="lg">Informasi Device</flux:heading>

                <flux:input
                    wire:model="imei"
                    label="IMEI"
                    type="text"
                    placeholder="Masukkan IMEI device" />
                <flux:text class="text-sm text-gray-500">IMEI digunakan untuk identifikasi device yang digunakan</flux:text>
            </div>

            <div class="flex items-center gap-4 border-t pt-6">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
