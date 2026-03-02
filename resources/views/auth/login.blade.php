<x-guest-layout>
    <div class="w-full max-w-md">
        <div class="bg-slate-900/80 backdrop-blur-md rounded-3xl border border-white/10 shadow-[0_25px_70px_rgba(15,23,42,0.85)] px-8 py-9">

            {{-- Logo grande --}}
            <div class="flex justify-center mb-6">
                <img
                    src="{{ asset('images/logo-formosa.png') }}"
                    alt="Legislatura Formosa - Logo"
                    class="block w-full max-w-[440px] h-auto drop-shadow-[0_0_30px_rgba(0,0,0,0.65)]"
                />
            </div>

            {{-- Título + leyenda (adentro del card) --}}
            <div class="text-center mb-7">
                <h1 class="text-xl md:text-2xl font-semibold text-slate-100">
                    Sistema de Gestión de Capacitaciones
                </h1>
                <p class="text-sm text-slate-400 mt-2">
                    Plataforma de inscripción, seguimiento y certificación de capacitaciones.
                </p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-1 pl-1">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required autofocus autocomplete="username"
                        class="block w-full rounded-xl border-0 bg-slate-950/50 py-3 px-4 text-white
                               ring-1 ring-white/10 placeholder:text-slate-500
                               focus:ring-2 focus:ring-blue-500 focus:bg-slate-950/70 transition"
                        placeholder="ejemplo@correo.com"
                    />
                    @error('email')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-1 pl-1">Contraseña</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required autocomplete="current-password"
                        class="block w-full rounded-xl border-0 bg-slate-950/50 py-3 px-4 text-white
                               ring-1 ring-white/10 placeholder:text-slate-500
                               focus:ring-2 focus:ring-blue-500 focus:bg-slate-950/70 transition"
                        placeholder="••••••••"
                    />
                    @error('password')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="rounded bg-slate-800 border-slate-600 text-blue-500 shadow-sm">
                        <span class="ms-2 text-sm text-slate-400">Recordarme</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-sm text-blue-400 hover:text-blue-300 hover:underline underline-offset-4">
                            ¿Olvidaste tu clave?
                        </a>
                    @endif
                </div>

                <div class="pt-1">
                    <button
                        type="submit"
                        class="w-full py-3 bg-gradient-to-r from-blue-600 to-cyan-500
                               hover:from-blue-500 hover:to-cyan-400 text-white font-bold rounded-xl
                               shadow-[0_0_22px_-8px_rgba(59,130,246,0.7)]
                               transition-transform hover:scale-[1.01]"
                    >
                        INGRESAR
                    </button>
                </div>

                @if (Route::has('register'))
                    <div class="mt-6 text-center border-t border-white/10 pt-4">
                        <p class="text-sm text-slate-400">
                            ¿No tienes una cuenta?
                            <a href="{{ route('register') }}"
                               class="font-semibold text-blue-400 hover:text-blue-300 hover:underline underline-offset-4 ml-1">
                                Crear cuenta nueva
                            </a>
                        </p>
                    </div>
                @endif
            </form>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            © {{ now()->year }} AACOP · Legislatura de la Provincia de Formosa. Todos los derechos reservados.
        </p>
    </div>
</x-guest-layout>
