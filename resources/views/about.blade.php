<x-layouts.app title="About TwinBug" meta-description="Meet the team behind TwinBug and learn how the platform helps teams detect duplicate bug reports.">
    {{-- Hero Section --}}
    <section class="about-hero relative overflow-hidden bg-[#0d2d22] text-white">
        {{-- Subtle ambient glow --}}
        <div class="pointer-events-none absolute -right-24 -top-24 size-96 rounded-full bg-[#287755]/25 blur-[110px] motion-safe:animate-orb-drift" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-20 bottom-0 size-80 rounded-full bg-[#78b79a]/10 blur-[100px] motion-safe:animate-orb-drift [animation-delay:-6s]" aria-hidden="true"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 sm:py-24 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 rounded-full border border-[#527a68]/50 bg-[#164333]/80 px-3.5 py-1.5 text-xs font-bold uppercase tracking-[.18em] text-[#78b79a]">
                    <span class="size-2 rounded-full bg-[#34d399] motion-safe:animate-pulse"></span>
                    About Us
                </span>
                <h1 class="mt-5 max-w-3xl font-serif text-4xl font-bold leading-[1.1] tracking-tight sm:text-5xl lg:text-6xl">
                    Meet the Team Behind TwinBug
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-[#b5c8bf] sm:text-lg">
                    We are a team of developers and innovators building smarter solutions for multimodal duplicate bug report detection.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 backdrop-blur-sm">
                        <p class="font-mono text-xs uppercase tracking-wider text-[#78b79a]">Team</p>
                        <p class="mt-0.5 text-sm font-semibold text-white">4 Core Engineers</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 backdrop-blur-sm">
                        <p class="font-mono text-xs uppercase tracking-wider text-[#78b79a]">Engine</p>
                        <p class="mt-0.5 text-sm font-semibold text-white">Text + Visual AI</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 backdrop-blur-sm">
                        <p class="font-mono text-xs uppercase tracking-wider text-[#78b79a]">Stack</p>
                        <p class="mt-0.5 text-sm font-semibold text-white">Laravel &amp; Tailwind</p>
                    </div>
                </div>
            </div>

            {{-- Animated Orbital Visual --}}
            <div class="relative mx-auto flex aspect-square w-full max-w-[340px] items-center justify-center lg:col-span-5" aria-hidden="true">
                <div class="absolute inset-4 rounded-full border border-dashed border-[#527a68]/50 motion-safe:animate-[spin_45s_linear_infinite]"></div>
                <div class="absolute inset-12 rounded-full border border-[#527a68]/40 bg-[#164333]/40 motion-safe:animate-[spin_30s_linear_infinite_reverse]"></div>
                <div class="relative grid size-32 place-items-center rounded-full border border-[#527a68] bg-[#164333] text-[#8fc5a9] shadow-[0_0_50px_rgba(52,211,153,0.18)]">
                    <x-auth.icon name="bug" class="size-16 motion-safe:animate-pulse-slow" />
                </div>

                <div class="absolute left-0 top-1/4 rounded-xl border border-white/15 bg-[#133a2c]/90 px-4 py-2.5 shadow-lg backdrop-blur-md transition duration-500 hover:-translate-y-1">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-[#78b79a]">01</p>
                    <p class="text-sm font-semibold text-white">Build</p>
                </div>
                <div class="absolute right-0 top-1/3 rounded-xl border border-white/15 bg-[#133a2c]/90 px-4 py-2.5 shadow-lg backdrop-blur-md transition duration-500 hover:-translate-y-1">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-[#78b79a]">02</p>
                    <p class="text-sm font-semibold text-white">Analyze</p>
                </div>
                <div class="absolute bottom-2 rounded-xl border border-white/15 bg-[#133a2c]/90 px-4 py-2.5 shadow-lg backdrop-blur-md transition duration-500 hover:-translate-y-1">
                    <p class="font-mono text-[10px] uppercase tracking-wider text-[#78b79a]">03</p>
                    <p class="text-sm font-semibold text-white">Deliver</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Our Product Section --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-24 lg:px-8">
        <div class="reveal-on-scroll">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-[#398464]">Our Product</p>
            <h2 class="mt-3 font-serif text-3xl font-bold tracking-tight text-[#14231c] sm:text-4xl">About TwinBug</h2>
            <p class="mt-4 max-w-4xl text-base leading-7 text-[#68766f]">
                TwinBug is a multimodal duplicate bug report detection platform designed to help development teams identify similar bug reports through text and image analysis. By combining semantic text understanding and visual similarity detection, TwinBug streamlines bug triage and keeps issue backlogs clean.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['bug', 'Multimodal Bug Detection', 'Understand bug reports through both written context and visual screenshot evidence.', 'reveal-delay-100'],
                ['sparkles', 'AI-Powered Similarity Analysis', 'Surface relevant historical reports through semantic text and visual matching.', 'reveal-delay-200'],
                ['search', 'Efficient Bug Triage', 'Give development teams structured similarity scores for faster review decisions.', 'reveal-delay-300'],
            ] as [$icon, $title, $description, $delay])
                <article class="reveal-on-scroll {{ $delay }} group rounded-2xl border border-[#e1e9e5] bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#b9d3c6] hover:shadow-md">
                    <span class="grid size-12 place-items-center rounded-xl bg-[#f0f7f3] text-[#287755] transition-transform duration-300 group-hover:scale-110">
                        <x-auth.icon :name="$icon" class="size-6" />
                    </span>
                    <h3 class="mt-5 font-serif text-lg font-semibold text-[#1d2c25]">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-[#68766f]">{{ $description }}</p>
                </article>
            @endforeach
        </div>

        {{-- Tech Stack Strip --}}
        <div class="reveal-on-scroll reveal-delay-200 mt-10 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#e1e9e5] bg-[#f8fbf9] px-6 py-4">
            <span class="text-xs font-bold uppercase tracking-[.15em] text-[#398464]">Built With</span>
            <div class="flex flex-wrap items-center gap-2.5">
                @foreach (['Laravel', 'PHP 8.5', 'Tailwind CSS', 'Multimodal AI', 'MySQL', 'GitHub Actions'] as $tech)
                    <span class="rounded-full border border-[#dce6e0] bg-white px-3.5 py-1 text-xs font-semibold text-[#2d3e35] shadow-2xs">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Meet Our Team Section --}}
    <section class="bg-[#f4f7f5] px-4 py-20 sm:px-6 sm:py-24 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="reveal-on-scroll mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-[.18em] text-[#398464]">People &amp; Collaboration</p>
                <h2 class="mt-3 font-serif text-3xl font-bold tracking-tight text-[#14231c] sm:text-4xl">Meet Our Team</h2>
                <p class="mt-3 text-base leading-7 text-[#68766f]">Four specialized roles working together to shape TwinBug into a dependable software product.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($teamMembers as $index => $member)
                    @php
                        $delayClass = 'reveal-delay-' . (($index + 1) * 100);
                    @endphp
                    <article class="reveal-on-scroll {{ $delayClass }} group flex flex-col overflow-hidden rounded-2xl border border-[#e1e9e5] bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#b9d3c6] hover:shadow-lg">
                        {{-- Avatar Header --}}
                        <div class="relative flex flex-col items-center bg-gradient-to-br from-[#123c2e] via-[#184c3a] to-[#236b51] px-5 pt-8 pb-6">
                            <div class="relative size-24 overflow-hidden rounded-full border-4 border-white/90 bg-[#e8f2ed] shadow-lg transition duration-500 group-hover:scale-105">
                                <img
                                    src="{{ $member['avatar'] }}"
                                    alt="{{ $member['name'] }}"
                                    loading="lazy"
                                    onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                    class="size-full object-cover"
                                >
                                <div class="hidden size-full place-items-center bg-[#dcebe3] font-serif text-xl font-bold text-[#123c2e] grid">
                                    {{ $member['initials'] }}
                                </div>
                            </div>
                            <span class="mt-4 inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold tracking-wide text-[#d4efe1] backdrop-blur-xs">
                                {{ $member['role'] }}
                            </span>
                        </div>

                        {{-- Card Body --}}
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <h3 class="font-serif text-lg font-bold leading-snug text-[#1d2c25]">{{ $member['name'] }}</h3>
                                <p class="mt-1 font-mono text-xs text-[#7c8983]">NIM {{ $member['nim'] }}</p>
                                <p class="mt-3 text-sm leading-6 text-[#68766f]">{{ $member['bio'] }}</p>

                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach ($member['skills'] as $skill)
                                        <span class="rounded-md bg-[#f1f6f3] px-2.5 py-1 text-[11px] font-medium text-[#287755]">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-5 border-t border-[#e5ece8] pt-4">
                                <a
                                    href="{{ $member['github'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group/link inline-flex items-center gap-2 text-sm font-semibold text-[#19513D] transition hover:text-[#287755]"
                                >
                                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ '@' . $member['username'] }}</span>
                                    <span aria-hidden="true" class="transition-transform duration-200 group-hover/link:translate-x-0.5">↗</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Mission Banner --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="reveal-on-scroll relative overflow-hidden flex flex-col gap-5 rounded-3xl bg-[#0d2d22] p-8 text-white sm:flex-row sm:items-center sm:p-12">
            <div class="pointer-events-none absolute -right-16 -bottom-16 size-64 rounded-full bg-[#287755]/30 blur-3xl" aria-hidden="true"></div>
            <span class="relative grid size-14 shrink-0 place-items-center rounded-xl bg-white/10 text-[#9ccab2] motion-safe:animate-pulse-slow">
                <x-auth.icon name="sparkles" class="size-7" />
            </span>
            <div class="relative">
                <p class="text-xs font-bold uppercase tracking-[.18em] text-[#78b79a]">Our Mission</p>
                <p class="mt-2 font-serif text-2xl font-semibold leading-snug sm:text-3xl">
                    Making bug tracking smarter, faster, and more efficient through intelligent duplicate detection.
                </p>
            </div>
        </div>
    </section>
</x-layouts.app>
