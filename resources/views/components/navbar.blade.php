@php use Illuminate\Support\Facades\Route; @endphp
<nav x-data="{ mobileMenuIsOpen: false }" x-on:click.away="mobileMenuIsOpen = false"
     class="fixed top-0 left-0 w-full flex items-center justify-between px-6 py-4 backdrop-blur-md z-50">
    <a href="{{ route('home') }}" class="text-2xl flex items-center">
        <img src="{{ asset('img/logo.svg') }}" alt="brand logo" class="w-12"/>
        <img src="{{ asset('img/text.svg') }}" alt="brand text" class="w-30"/>
        @if (Route::is('opensource'))
            <span class="text-base font-bold text-white ml-2">{{ __('navigation.opensource') }}</span>
        @elseif(Route::is('projects'))
            <span class="text-base font-bold text-white ml-2">{{ __('navigation.projects') }}</span>
        @endif
    </a>

    <ul class="hidden items-center gap-4 md:flex">
        <li>
            <x-link href="{{ route('projects') }}" class="flex items-center"><i
                    class="icon-book mr-1"></i> {{ __('navigation.projects') }}
            </x-link>
        </li>
        <li>
            <x-link href="{{ route('opensource') }}" class="flex items-center"><i
                    class="icon-code mr-1"></i> {{ __('navigation.opensource') }}
            </x-link>
        </li>
        <li>
            <x-dropdown :open="false">
                <x-dropdown.trigger openWithClick="both" tooltip="Open menu">
                    <x-button>{{ __('navigation.language') }}</x-button>
                </x-dropdown.trigger>

                <x-dropdown.items position="bottom">
                    <x-dropdown.item
                        href="{{ route('set-language', ['lang' => 'de']) }}">{{ __('navigation.languages.de') }}</x-dropdown.item>
                    <x-dropdown.item
                        href="{{ route('set-language', ['lang' => 'en']) }}">{{ __('navigation.languages.en') }}</x-dropdown.item>
                </x-dropdown.items>
            </x-dropdown>
        </li>
    </ul>

    <button x-on:click="mobileMenuIsOpen = !mobileMenuIsOpen"
            x-bind:class="mobileMenuIsOpen ? 'fixed top-6 right-6 z-20' : null" type="button"
            class="flex text-on-surface dark:text-on-surface-dark md:hidden" aria-controls="mobileMenu">
        <i class="icon-menu cursor-pointer" x-show="!mobileMenuIsOpen"></i>
        <i class="icon-x cursor-pointer" x-show="mobileMenuIsOpen"></i>
    </button>
    <ul x-cloak x-show="mobileMenuIsOpen"
        x-transition:enter="transition motion-reduce:transition-none ease-out duration-300"
        x-transition:enter-start="-translate-y-full" x-transition:enter-end="translate-y-0"
        x-transition:leave="transition motion-reduce:transition-none ease-out duration-300"
        x-transition:leave-start="translate-y-0" x-transition:leave-end="-translate-y-full" id="mobileMenu"
        class="fixed max-h-svh overflow-y-auto inset-x-0 top-0 z-10 flex flex-col divide-y divide-outline rounded-b-radius border-b border-outline bg-surface-alt px-6 pb-6 pt-20 dark:divide-outline-dark dark:border-outline-dark dark:bg-surface-dark-alt md:hidden">
        <li>
            <x-link href="{{ route('projects') }}" class="py-4 flex items-center"><i class="icon-book mr-1"></i>
                {{ __('navigation.projects') }}
            </x-link>
        </li>
        <li>
            <x-link href="{{ route('opensource') }}" class="py-4 flex items-center"><i class="icon-code mr-1"></i>
                {{ __('navigation.opensource') }}
            </x-link>
        </li>
    </ul>
</nav>
<div class="h-20"></div>
