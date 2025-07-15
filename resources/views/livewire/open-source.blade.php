<div>
    <section class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">
        <img src="{{ asset('img/bg.svg') }}" alt=""
             class="absolute inset-0 w-full h-full object-cover z-0 pointer-events-none scale-x-[-1]"/>
        <div class="relative z-10 flex flex-col items-center gap-6 pt-12 pb-24">
            <span class="flex items-center gap-4" data-aos="fade-down">
                <img src="{{ asset('img/text.svg') }}" alt="CyanFox Text" class="w-72 drop-shadow-lg"/>
                <span class="text-2xl md:text-4xl font-bold text-white">Open Source</span>
            </span>
            <h1 class="text-4xl md:text-6xl text-center font-bold bg-gradient-to-r from-cyan-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent pb-2"
                data-aos="fade-up">
                {{ __('opensource.title') }}
            </h1>
            <div class="flex gap-4" data-aos="fade-up" data-aos-delay="200">
                <x-button link="https://github.com/CyanFox" target="_blank" class="font-semibold">
                    <i class="icon-github mr-1"></i> GitHub
                </x-button>
                <x-button link="{{ route('projects') }}" color="info" class="font-semibold">
                    {{ __('opensource.projects') }} <i class="icon-arrow-right ml-1"></i>
                </x-button>
            </div>
        </div>
    </section>

    <div class="bg-gradient-to-b from-cyan-700 via-blue-800 to-indigo-800">
        <section class="relative z-10 py-24">
            <div class="max-w-5xl mx-auto px-4 flex flex-col items-center">
                <img src="{{ asset('img/logo.svg') }}" alt="CyanFox Logo" class="w-32 mb-6 drop-shadow-xl"/>
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 text-center" data-aos="fade-up">
                    {{ __('opensource.together_title') }}
                </h2>
                <p class="text-lg md:text-2xl text-blue-100 mb-8 text-center max-w-2xl" data-aos="fade-up" data-aos-delay="100">
                    {{ __('opensource.together_description') }}
                </p>
                <div class="grid md:grid-cols-3 gap-8 w-full mt-8 text-5xl text-white">
                    <div class="rounded-2xl shadow-xl p-8 flex flex-col items-center transition-transform duration-500 ease-in-out hover:scale-105"
                         data-aos="fade-up">
                        <i class="icon-globe mb-2 text-cyan-400"></i>
                        <h3 class="text-xl font-semibold mb-2">{{ __('opensource.together_cards.exchange_title') }}</h3>
                        <p class="text-center text-base">{{ __('opensource.together_cards.exchange_description') }}</p>
                    </div>
                    <div class="rounded-2xl shadow-xl p-8 flex flex-col items-center transition-transform duration-500 ease-in-out hover:scale-105"
                         data-aos="fade-up" data-aos-delay="100">
                        <i class="icon-git-branch mb-2 text-green-400"></i>
                        <h3 class="text-xl font-semibold mb-2">{{ __('opensource.together_cards.diversity_title') }}</h3>
                        <p class="text-center text-base">{{ __('opensource.together_cards.diversity_description') }}</p>
                    </div>
                    <div class="rounded-2xl shadow-xl p-8 flex flex-col items-center transition-transform duration-500 ease-in-out hover:scale-105"
                         data-aos="fade-up" data-aos-delay="200">
                        <i class="icon-lightbulb mb-2 text-yellow-400"></i>
                        <h3 class="text-xl font-semibold mb-2">{{ __('opensource.together_cards.innovation_title') }}</h3>
                        <p class="text-center text-base">{{ __('opensource.together_cards.innovation_description') }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative z-10 py-24">
            <div class="max-w-5xl mx-auto px-4 flex flex-col items-center">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 text-center" data-aos="fade-up">
                    {{ __('opensource.our_values') }}
                </h2>
                <div class="grid md:grid-cols-3 gap-8 w-full mt-8 text-5xl text-white">
                    <div class="flex flex-col items-center" data-aos="fade-up">
                        <div class="bg-opacity-10 rounded-full p-6 mb-4 shadow-lg text-3xl flex justify-center items-center">
                            <i class="icon-users text-cyan-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">{{ __('opensource.values.collaboration_title') }}</h3>
                        <p class="text-center text-base">{{ __('opensource.values.collaboration_description') }}</p>
                    </div>
                    <div class="flex flex-col items-center" data-aos="fade-up" data-aos-delay="100">
                        <div class="bg-opacity-10 rounded-full p-6 mb-4 shadow-lg text-3xl flex justify-center items-center">
                            <i class="icon-code text-blue-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">{{ __('opensource.values.openness_title') }}</h3>
                        <p class="text-center text-base">{{ __('opensource.values.openness_description') }}</p>
                    </div>
                    <div class="flex flex-col items-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-opacity-10 rounded-full p-6 mb-4 shadow-lg text-3xl flex justify-center items-center">
                            <i class="icon-star text-indigo-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">{{ __('opensource.values.quality_title') }}</h3>
                        <p class="text-center text-base">{{ __('opensource.values.quality_description') }}.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative z-10 py-24">
            <div class="max-w-5xl mx-auto px-4 flex flex-col items-center">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 text-center" data-aos="fade-up">
                    {{ __('opensource.our_contribution') }}
                </h2>
                <p class="text-lg md:text-xl text-blue-100 mb-8 text-center max-w-2xl" data-aos="fade-up" data-aos-delay="100">
                    {{ __('opensource.contribution_description') }}
                </p>
            </div>
        </section>
    </div>
</div>
