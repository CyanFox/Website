<footer
    class="relative text-center flex flex-col items-center bg-surface-dark-alt justify-center px-8 py-8 md:px-72 gap-4 border-t border-outline-dark">
    <a href="{{ route('home') }}" class="text-2xl flex items-center">
        <img src="{{ asset('img/logo.svg') }}" alt="brand logo" class="w-12"/>
        <img src="{{ asset('img/text.svg') }}" alt="brand text" class="w-30"/>
        @if (Route::is('opensource'))
            <span class="text-base font-bold text-white ml-2">Open Source</span>
        @elseif(Route::is('projects'))
            <span class="text-base font-bold text-white ml-2">Projects</span>
        @endif
    </a>

    <div class="flex gap-6 text-sm">
        <x-link href="{{ route('impress') }}" class="flex items-center"><i class="icon-info mr-1"></i> {{ __('navigation.impress') }}</x-link>
        <x-link href="{{ route('privacy') }}" class="flex items-center"><i class="icon-info mr-1"></i> {{ __('navigation.privacy') }}</x-link>
        <x-link href="https://github.com/CyanFox" class="flex items-center" target="_blank"><i class="icon-github mr-1"></i> GitHub</x-link>
        <x-link href="mailto:info@cyanfox.de" class="flex items-center"><i class="icon-mail mr-1"></i> {{ __('navigation.contact') }}</x-link>
    </div>

    <div class="text-xs text-on-surface-dark">
        &copy; {{ date('Y') }} CyanFox
        <span class="text-on-surface-dark-alt">·</span>
        <span class="text-on-surface-dark-alt">{{ __('navigation.all_rights_reserved') }}</span>
    </div>
</footer>
