<x-layout :profile="$profile">
    <section class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr] items-start">
        <div>
            <div class="glass-panel rounded-[2rem] border border-white/10 p-10">
                <div class="space-y-6">
                    <span class="inline-flex rounded-full bg-fuchsia-500/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-fuchsia-300">CV Interaktif</span>
                    <h1 class="text-4xl font-bold">{{ $profile['name'] }} — {{ $profile['profession'] }}</h1>
                    <p class="text-slate-300 max-w-3xl">Unduh CV: <a target="_blank" href="{{ $profile['cv_url'] }}" class="text-accent underline">klik di sini</a> atau lihat tampilan interaktif di sebelah kanan.</p>

                    <div class="mt-6 space-y-4">
                        <h2 class="text-2xl font-semibold text-white">Ringkasan</h2>
                        <p class="text-slate-300">{{ $about['description'] }}</p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-6 rounded-xl bg-zinc-900 border border-zinc-800">
                            <h3 class="text-lg font-semibold">Kontak</h3>
                            <ul class="mt-3 text-slate-300 space-y-1">
                                <li>Telepon: {{ $profile['phone'] }}</li>
                                <li>Email: {{ $profile['email'] }}</li>
                                <li>Lokasi: {{ $profile['location'] }}</li>
                            </ul>
                        </div>
                        <div class="p-6 rounded-xl bg-zinc-900 border border-zinc-800">
                            <h3 class="text-lg font-semibold">Keahlian</h3>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($service['items'] as $s)
                                    <span class="inline-flex items-center rounded-full bg-white/5 px-3 py-1 text-sm text-slate-200">{{ $s }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="perspective-1000">
                <div id="cv-3d" data-profile-img="{{ asset('images/' . $profile['image']) }}" class="w-full max-w-md mx-auto h-96 relative will-change-transform">
                    <canvas id="cv-canvas" class="absolute inset-0 w-full h-full"></canvas>
                    <div class="card-3d-cube absolute inset-0 m-auto w-80 h-80 rounded-2xl shadow-2xl transition-transform duration-200 relative z-10"
                        style="transform-style: preserve-3d;">
                        <!-- Front -->
                        <div class="face front absolute inset-0 rounded-2xl bg-gradient-to-br from-fuchsia-500/80 to-indigo-500/70 p-6 text-white flex flex-col justify-between" style="transform: translateZ(40px);">
                            <div>
                                <img src="{{ asset('images/' . $profile['image']) }}" alt="{{ $profile['name'] }}" class="w-24 h-24 rounded-full object-cover border-2 border-white/20" />
                                <h3 class="mt-4 text-xl font-semibold">{{ $profile['name'] }}</h3>
                                <p class="text-sm text-white/80">{{ $profile['profession'] }}</p>
                            </div>
                            <div class="text-sm text-white/90">
                                <p>{{ \Illuminate\Support\Str::limit($about['description'], 120) }}</p>
                            </div>
                        </div>
                        <!-- Right -->
                        <div class="face right absolute inset-0 rounded-2xl bg-zinc-900/90 p-6 text-slate-300" style="transform: rotateY(90deg) translateZ(40px);">
                            <h4 class="font-semibold">Pengalaman</h4>
                            <ul class="mt-3 text-sm space-y-2">
                                @php
                                    $expContents = \Illuminate\Support\Facades\Storage::disk('data')->get('experience.json');
                                    $expData = $expContents ? json_decode($expContents, true) : [];
                                @endphp
                                @foreach(($expData['items'] ?? []) as $exp)
                                    <li class="text-slate-300"><strong>{{ $exp['position'] ?? $exp['company'] }}</strong><div class="text-xs text-slate-400">{{ $exp['date'] ?? '' }}</div></li>
                                @endforeach
                            </ul>
                        </div>
                        <!-- Left -->
                        <div class="face left absolute inset-0 rounded-2xl bg-zinc-800/90 p-6 text-slate-300" style="transform: rotateY(-90deg) translateZ(40px);">
                            <h4 class="font-semibold">Keahlian</h4>
                            <div class="mt-3 flex flex-wrap gap-2 text-sm">
                                @foreach($service['items'] as $s)
                                    <span class="inline-flex items-center rounded bg-white/5 px-3 py-1">{{ $s }}</span>
                                @endforeach
                            </div>
                        </div>
                        <!-- Back -->
                        <div class="face back absolute inset-0 rounded-2xl bg-gradient-to-br from-cyan-400/20 to-sky-700/10 p-6 text-slate-200" style="transform: rotateY(180deg) translateZ(40px);">
                            <h4 class="font-semibold">Kontak & Sosial</h4>
                            <div class="mt-3 text-sm text-slate-300">
                                <div>Github: <a target="_blank" href="{{ $profile['github_url'] }}" class="underline">GitHub</a></div>
                                <div class="mt-1">LinkedIn: <a target="_blank" href="{{ $profile['linkedin_url'] }}" class="underline">LinkedIn</a></div>
                            </div>
                        </div>
                        <!-- Top -->
                        <div class="face top absolute inset-0 rounded-2xl bg-zinc-900/80" style="transform: rotateX(90deg) translateZ(40px);"></div>
                        <!-- Bottom -->
                        <div class="face bottom absolute inset-0 rounded-2xl bg-zinc-900/80" style="transform: rotateX(-90deg) translateZ(40px);"></div>
                    </div>
                    <div class="cv-fallback absolute inset-0 flex items-center justify-center p-6">
                        <div class="rounded-2xl bg-zinc-900/85 p-6 border border-zinc-800 text-center">
                            <h3 class="text-lg font-semibold text-white">Versi ringan CV</h3>
                            <p class="text-slate-300 mt-2">Perangkat Anda tidak mendukung efek 3D atau berada di mode mobile. Anda masih dapat mengunduh CV.</p>
                            <div class="mt-4"><a target="_blank" href="{{ $profile['cv_url'] ?: '#' }}" class="bg-accent text-black font-medium px-4 py-2 rounded">Unduh CV</a></div>
                        </div>
                    </div>
                </div>
            </div>
            <p class="mt-6 text-center text-slate-400 text-sm">Arahkan kursor ke kotak untuk memutar, klik untuk membalik.</p>
        </div>
    </section>

    <style>
        .perspective-1000 { perspective: 1200px; }
        #cv-3d { perspective: 1200px; }
        .card-3d-cube { transform-style: preserve-3d; transition: transform 0.25s ease; }
        .card-3d-cube .face { position: absolute; backface-visibility: hidden; overflow: hidden; }
    </style>
    @vite('resources/js/cv-loader.js')

    <style>
        /* mobile / no-webgl fallback */
        #cv-3d.no-webgl .card-3d-cube { display: none; }
        #cv-3d.no-webgl canvas { display: none; }
        #cv-3d.no-webgl .cv-fallback { display: block; }
        #cv-3d .cv-fallback { display: none; }
    </style>
</x-layout>
