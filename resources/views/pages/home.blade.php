<x-layout :profile="$profile">
    <section class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-start">
        <div class="space-y-10">
            <div class="space-y-6">
                <span class="inline-flex rounded-full bg-fuchsia-500/15 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-fuchsia-300">Portofolio Modern</span>
                <h1 class="text-5xl sm:text-6xl font-black tracking-tight text-white">Halo, saya {{ $profile['name'] }}.</h1>
                <p class="max-w-3xl text-lg leading-8 text-slate-300">{{ $about['description'] }}</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('project') }}" class="inline-flex items-center justify-center rounded-full bg-fuchsia-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-fuchsia-400">Telusuri karya saya</a>
                    <a href="{{ route('experience') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Lihat pengalaman</a>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <article class="glass-panel relative overflow-hidden rounded-[2rem] border border-white/10 p-8 shadow-[0_30px_80px_-30px_rgba(0,0,0,0.65)]">
                    <div class="absolute inset-x-0 top-0 h-40 bg-[radial-gradient(circle_at_top,_rgba(168,85,247,0.24),transparent_55%)]"></div>
                    <div class="relative space-y-4 pt-10">
                        <p class="text-sm uppercase tracking-[0.3em] text-fuchsia-300/80">Tentang saya</p>
                        <h2 class="text-2xl font-semibold text-white">Pengalaman digital berbasis desain</h2>
                        <p class="text-sm leading-7 text-slate-300">Saya membangun situs web yang halus dengan sistem visual yang kuat, UI imersif, dan storytelling yang jelas. Setiap bagian dibuat agar terasa premium, modern, dan berkesan.</p>
                    </div>
                </article>
                <article class="glass-panel relative overflow-hidden rounded-[2rem] border border-white/10 p-8 shadow-[0_30px_80px_-30px_rgba(0,0,0,0.65)]">
                    <div class="absolute inset-x-0 top-0 h-40 bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.22),transparent_55%)]"></div>
                    <div class="relative space-y-4 pt-10">
                        <p class="text-sm uppercase tracking-[0.3em] text-sky-300/80">Keahlian unggulan</p>
                        <h2 class="text-2xl font-semibold text-white">Keahlian saya</h2>
                        <div class="mt-6 grid gap-3">
                            @foreach ($service['items'] as $item)
                                @if($item)
                                    <span class="inline-flex items-center rounded-full bg-white/5 px-4 py-2 text-sm text-slate-200">{{ $item }}</span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <div class="relative isolate">
            <div class="absolute inset-0 rounded-[2rem] bg-gradient-to-br from-fuchsia-500/20 via-indigo-500/10 to-cyan-400/10 blur-3xl"></div>
            <div class="group perspective-800 relative overflow-hidden rounded-[2.5rem] border border-white/10 bg-slate-950/90 p-6 shadow-[0_50px_120px_-50px_rgba(0,0,0,0.75)]">
                <div class="card-3d rounded-[2rem] border border-white/10 bg-slate-950 shadow-[inset_0_0_0_1px_rgba(255,255,255,0.04)] transition duration-500">
                    <div class="flex h-full flex-col items-center justify-center gap-6 rounded-[2rem] p-8">
                        <div class="relative rounded-full border border-white/10 bg-slate-900/80 p-1 shadow-[0_0_0_20px_rgba(255,255,255,0.02)]">
                            <img src="{{ asset('images/' . $profile['image']) }}" alt="{{ $profile['name'] }}" class="h-40 w-40 rounded-full object-cover" />
                        </div>
                        <div class="space-y-3 text-center">
                            <div class="text-sm uppercase tracking-[0.35em] text-white/60">Identitas 3D</div>
                            <h2 class="text-3xl font-semibold text-white">Jejak digital berani</h2>
                            <p class="max-w-sm text-sm leading-6 text-slate-300">Tata letak portofolio bertingkat dengan kedalaman, permukaan kaca, dan interaksi modern untuk menampilkan karya terbaik Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-16 space-y-8">
        <div class="grid gap-8 lg:grid-cols-[0.95fr_0.7fr]">
            <div class="glass-panel rounded-[2rem] border border-white/10 p-10">
                <div class="space-y-6">
                    <span class="inline-flex rounded-full bg-fuchsia-500/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-fuchsia-300">Tentang</span>
                    <h2 class="text-4xl font-semibold text-white">Seorang developer serba bisa dengan pendekatan desain yang utama.</h2>
                    <p class="max-w-3xl text-base leading-8 text-slate-300">Saya memadukan keterampilan teknis dengan desain antarmuka modern untuk menciptakan situs web yang terasa premium, mudah diakses, dan hidup. Setiap halaman dibuat untuk membantu karya Anda menonjol di dunia digital yang padat.</p>
                </div>
            </div>
            <div class="grid gap-4">
                <div class="glass-panel rounded-[2rem] border border-white/10 p-8">
                    <p class="text-sm uppercase tracking-[0.3em] text-sky-300/80">Kekuatan inti</p>
                    <ul class="mt-6 space-y-4 text-slate-300">
                        <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-fuchsia-500"></span>Desain UI/UX interaktif dengan gerakan dan kedalaman.</li>
                        <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-cyan-400"></span>Aplikasi web responsif menggunakan Laravel, Tailwind, dan tooling modern.</li>
                        <li class="flex items-start gap-3"><span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-violet-400"></span>Kode berkualitas tinggi, optimisasi performa, dan pengalaman pengguna yang mulus.</li>
                    </ul>
                </div>
                <div class="glass-panel rounded-[2rem] border border-white/10 p-8">
                    <p class="text-sm uppercase tracking-[0.3em] text-fuchsia-300/80">Siap untuk</p>
                    <div class="mt-6 grid gap-3 text-slate-300">
                        <span class="inline-flex items-center justify-between rounded-full bg-white/5 px-4 py-3">Redesign website</span>
                        <span class="inline-flex items-center justify-between rounded-full bg-white/5 px-4 py-3">Situs peluncuran portofolio</span>
                        <span class="inline-flex items-center justify-between rounded-full bg-white/5 px-4 py-3">Pengalaman landing terinspirasi 3D</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
