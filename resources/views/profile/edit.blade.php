<x-app-layout>
    <x-slot name="header">{{ __('Profile') }}</x-slot>

    <div class="app-container">
        <div class="space-y-6">
            <div class="form-container">
                <div class="form-header">
                    <h1>{{ __('Profile Information') }}</h1>
                </div>
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="form-container">
                <div class="form-header">
                    <h1>{{ __('Update Password') }}</h1>
                </div>
                @include('profile.partials.update-password-form')
            </div>

            <div class="form-container" style="border-left: 4px solid #dc2626;">
                <div class="form-header">
                    <h1 style="color: #dc2626;">{{ __('Delete Account') }}</h1>
                </div>
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
