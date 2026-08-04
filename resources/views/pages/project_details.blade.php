<x-layout>
    <section class="space-y-10">
        <div class="grid gap-10 lg:grid-cols-[0.95fr_0.65fr]">
            <div class="space-y-4">
                <span class="inline-flex rounded-full bg-fuchsia-500/10 px-4 py-2 text-sm font-semibold uppercase tracking-[0.35em] text-fuchsia-300">{{ $category }}</span>
                <h1 class="text-5xl font-black tracking-tight text-white">{{ $name }}</h1>
                <p class="max-w-3xl text-lg leading-8 text-slate-300">Tampilan proyek mendetail dengan tata letak modern, hierarki bersih, dan sentuhan visual imersif.</p>
            </div>
            <div class="glass-panel rounded-[2rem] border border-white/10 p-6 shadow-[0_35px_120px_-50px_rgba(0,0,0,0.65)]">
                <div class="relative overflow-hidden rounded-[1.75rem] border border-white/10 bg-slate-900/90">
                    <img src="{{ asset('images/' . $image) }}" alt="{{ $name }}" class="h-80 w-full object-cover" />
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-slate-950/95 via-transparent"></div>
                </div>
                <div class="mt-6 space-y-4 text-slate-300">
                    <h2 class="text-lg font-semibold text-white">Ikhtisar proyek</h2>
                    <p>{{ strip_tags($description) }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-6 text-slate-300">
            {!! $description !!}
        </div>
    </section>
</x-layout>
