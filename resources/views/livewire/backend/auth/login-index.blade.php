<div>
    <div
        class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 h-[600px] rounded-[3rem] overflow-hidden shadow-2xl border border-white/5">

        <div
            class="hidden lg:flex flex-col justify-center items-center relative overflow-hidden bg-black border-l border-white/5">
            <div class="absolute -top-20 -right-20 w-64 h-64 gold-gradient opacity-10 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 gold-gradient opacity-5 rounded-full blur-[100px]"></div>

            <div class="relative z-10 text-center p-12">
                <!-- Language Switcher -->
                <div class="flex justify-center mb-6">
                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $language)
                        <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                            class="mx-2 px-4 py-2 rounded-full text-xs font-bold transition-all duration-300 
                                {{ app()->getLocale() === $localeCode
                                    ? 'bg-[#d4af37] text-black shadow-lg'
                                    : 'text-gray-600 hover:bg-white/5 hover:text-white' }}">
                            {{ $language['native'] }}
                        </a>
                    @endforeach
                </div>

                <div
                    class="w-24 h-24 gold-gradient rounded-[2.5rem] flex items-center justify-center text-5xl font-black text-black mx-auto mb-8 shadow-2xl">
                    <img src="{{ asset('assets/images/nour.png') }}" alt="" srcset=""
                        style="height:100px; width: 200px; border-radius: 30px;">
                </div>
                <h1 class="text-4xl font-bold tracking-tighter mb-4 italic">نور <span
                        class="gold-text text-[#d4af37]">الإسلام</span></h1>
                <p class="text-gray-400 text-sm leading-relaxed max-w-xs mx-auto">
                    إدارة مبيعاتك، مخازنك، وزماماتك بأدق المعايير العالمية في سوق الذهب.
                </p>
            </div>

            <div class="absolute bottom-10 flex gap-8 opacity-40 grayscale hover:grayscale-0 transition duration-500">
                <div class="text-center">
                    <p class="text-[10px] uppercase tracking-widest">Global Price</p>
                    <p class="text-sm font-bold">$2,345.80</p>
                </div>
                <div class="text-center">
                    <p class="text-[10px] uppercase tracking-widest">System Status</p>
                    <p class="text-sm font-bold text-green-500">Secure</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col justify-center p-8 md:p-16 bg-[#080808]/80 backdrop-blur-md">
            <div class="mb-10 lg:hidden text-center">
                <div
                    class="w-16 h-16 gold-gradient rounded-2xl flex items-center justify-center text-3xl font-black text-black mx-auto mb-4">
                    <img src="{{ asset('assets/images/nour.png') }}" alt="" srcset=""
                        style="height:70px; width: 70px; border-radius: 10px;">
                </div>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-bold mb-2">{{ __('Welcome Back') }}</h2>
                <p class="text-gray-500 text-sm italic">{{ __('Login To Access') }}</p>
            </div>

            <form class="space-y-6" wire:submit="login">
                <div class="space-y-2">
                    <label
                        class="text-[10px] uppercase tracking-widest text-gray-500 mr-2 font-bold">{{ __('User Name') }}</label>
                    <div class="relative">
                        <input type="text" placeholder="email@example.com" wire:model="email"
                            class="w-full bg-white/5 border border-white/10 rounded-2xl px-12 py-3 text-sm input-focus transition-all @error('email') invalid @enderror">
                        <svg class="w-5 h-5 absolute left-5 top-4 text-gray-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        @error('email')
                            <p class="text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center mr-2">
                        <label
                            class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">{{ __('password') }}</label>
                        <a href="old-resetpassword.html" class="text-[10px] text-[#d4af37] hover:underline">
                            {{ __('Forget Password ?') }}</a>
                    </div>
                    <div class="relative">
                        <input type="password" placeholder="••••••••" wire:model="password"
                            class="w-full bg-white/5 border border-white/10 rounded-2xl px-12 py-3 text-sm input-focus transition-all @error('password') invalid @enderror">
                        <svg class="w-5 h-5 absolute left-5 top-4 text-gray-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                        @error('password')
                            <p class="text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 mr-2">
                    <input type="checkbox" id="remember" wire:model="rememberMe"
                        class="w-4 h-4 rounded border-white/10 bg-white/5 accent-[#d4af37]">
                    <label for="remember" class="text-xs text-gray-400">{{ __('Remember me on this device') }}</label>
                </div>

                <button type="submit"
                    class="w-full gold-gradient text-black font-black py-4 rounded-2xl glow-hover shadow-xl mt-4 uppercase tracking-widest text-sm">
                    <div wire:loading wire:target="login">
                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-gray-900 mx-auto"></div>
                    </div>
                    <div wire:loading.remove wire:target="login">
                        {{ __('Login') }}
                    </div>
                </button>
            </form>

            <footer class="mt-12 text-center">
                <p class="text-gray-400 text-[10px] uppercase tracking-tighter">
                    {{ __('Yaqoot') }} - {{ __('Nour Eleslam') }} &copy; 2016 - {{ date('Y') }} <br>
                    {{ __('Developed by') }} <span class="text-white">MTG</span>
                </p>
            </footer>
        </div>

    </div>
</div>
