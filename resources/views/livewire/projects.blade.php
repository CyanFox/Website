<div>
    <section class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden">
        <img src="{{ asset('img/bg.svg') }}" alt=""
             class="absolute inset-0 w-full h-full object-cover z-0 pointer-events-none scale-x-[-1]"/>
        <div class="relative z-10 flex flex-col items-center gap-6 pt-12 pb-24">
            <span class="flex items-center gap-4" data-aos="fade-down">
                <img src="{{ asset('img/text.svg') }}" alt="CyanFox Text" class="w-72 drop-shadow-lg"/>
                <span class="text-2xl md:text-4xl font-bold text-white">Projects</span>
            </span>
            <h1 class="text-4xl md:text-6xl text-center font-bold bg-gradient-to-r from-cyan-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent pb-2"
                data-aos="fade-up">
                {{ __('projects.title') }}
            </h1>
            <div class="flex gap-4" data-aos="fade-up" data-aos-delay="200">
                <x-button link="https://github.com/CyanFox" target="_blank" class="font-semibold">
                    <i class="icon-github mr-1"></i> GitHub
                </x-button>
            </div>
        </div>
    </section>

    <section class="mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($projects as $project)
                @if($project['name'] == '.github')
                    @continue
                @endif
                <div
                    class="rounded-3xl shadow-2xl p-8 flex flex-col items-center transition-transform duration-500 ease-in-out hover:scale-105 group relative"
                    data-aos="fade-up" data-aos-delay="100">
                    <a class="text-2xl font-bold mb-3 text-cyan-300 group-hover:text-white transition" href="{{ $project['html_url'] }}" target="_blank">
                        {{ $project['name'] }}
                    </a>
                    <p class="text-blue-100 text-center mb-6 min-h-[60px] cursor-default">
                        {{ $project['description'] ?? 'No description provided.' }}
                    </p>
                    <div class="flex items-center gap-4 mt-auto">
                        <a href="{{ $project['html_url'] }}" target="_blank"
                           class="inline-flex items-center px-4 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-700 text-white font-semibold shadow transition">
                            <i class="icon-github mr-2"></i> GitHub
                        </a>
                        @isset($project['stargazers_count'])
                            <span class="flex items-center gap-1 text-yellow-300 font-medium">
                            <i class="icon-star"></i> {{ $project['stargazers_count'] }}
                        </span>
                        @endisset
                        @isset($project['forks_count'])
                            <span class="flex items center gap-1 text-green-300 font-medium">
                            <i class="icon-git-branch"></i> {{ $project['forks_count'] }}
                        </span>
                        @endisset

                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
