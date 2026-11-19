<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nombre completo -->
        <div>
            <x-input-label for="name" value="Nombre completo" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Correo electrónico -->
        <div class="mt-4">
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Tipo de Cuenta (Rol) -->
        <div class="mt-4">
            <x-input-label for="rol" value="Tipo de Cuenta" />
            <select id="rol" name="rol" required
                    class="border-gray-300 focus:border-red-600 focus:ring-red-600 rounded-md shadow-sm block mt-1 w-full text-sm">
                <option value="cliente" {{ old('rol') === 'cliente' ? 'selected' : '' }}>
                    Cliente (Inscribir equipos y participar en torneos)
                </option>
                <option value="organizador" {{ old('rol') === 'organizador' ? 'selected' : '' }}>
                    Organizador (Crear y administrar torneos)
                </option>
            </select>
            <x-input-error :messages="$errors->get('rol')" class="mt-2" />
        </div>

        <!-- Contraseña -->
        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirmar contraseña -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-600" href="{{ route('login') }}">
                ¿Ya tienes una cuenta? Inicia sesión
            </a>

            <x-primary-button class="ms-4" style="background-color: #B91C1C;">
                Crear Cuenta
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>