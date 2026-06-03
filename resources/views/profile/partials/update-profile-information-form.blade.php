<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Photo de profil --}}
        <div x-data="{ photoPreview: @js($user->photo ? asset('storage/' . $user->photo) : null) }">
            <x-input-label for="photo" :value="__('Photo de profil')" />
            
            <div class="mt-4 flex gap-6">
                {{-- Aperçu photo --}}
                <div class="flex-shrink-0">
                    @if($user->photo)
                        <img id="photo-display" 
                             src="{{ asset('storage/' . $user->photo) }}"
                             alt="Photo de profil"
                             class="w-24 h-24 rounded-full object-cover shadow-md"
                             onerror="this.src='/images/placeholder-user.jpg'">
                    @else
                        <div id="photo-display"
                             class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-3xl shadow-md">
                            👤
                        </div>
                    @endif
                </div>
                
                {{-- Input upload --}}
                <div class="flex-1">
                    <input type="file" 
                           id="photo" 
                           name="photo" 
                           accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-100 file:text-green-700 hover:file:bg-green-200 transition">
                    <p class="mt-2 text-xs text-gray-500">Max 2MB. Formats: JPG, PNG, GIF</p>
                    
                    {{-- Aperçu avant upload --}}
                    <div x-show="photoPreview" class="mt-4">
                        <img :src="photoPreview" 
                             alt="Aperçu"
                             class="h-32 rounded-lg object-cover shadow-sm">
                    </div>
                    
                    <script>
                        document.getElementById('photo').addEventListener('change', function(e) {
                            const file = e.target.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(event) {
                                    document.getElementById('photo-display').innerHTML = 
                                        '<img src="' + event.target.result + '" class="w-full h-full rounded-full object-cover">';
                                    document.querySelector('[x-data*="photoPreview"]').setAttribute('x-data', 
                                        '{ photoPreview: "' + event.target.result + '" }');
                                };
                                reader.readAsDataURL(file);
                            }
                        });
                    </script>
                </div>
            </div>
            
            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
