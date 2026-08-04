@php
use Illuminate\Support\Str;
@endphp

<x-layout>
    <section class="space-y-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="space-y-3">
                <h2 class="text-4xl font-semibold text-white">{{ $heading }}</h2>
                <p class="max-w-3xl text-sm leading-7 text-slate-400">Kumpulan proyek terkurasi dengan antarmuka modern, dampak bisnis, dan desain UI yang kuat.</p>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($items as $item)
                <a href="{{ route('project.show', $item['id']) }}" class="group relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/80 p-0 text-left shadow-[0_30px_80px_-30px_rgba(0,0,0,0.65)] transition duration-500 hover:-translate-y-1 hover:border-white/20 hover:bg-slate-900/95">
                    <div class="absolute inset-x-0 top-0 h-40 bg-[radial-gradient(circle_at_top,_rgba(168,85,247,0.22),transparent_55%)]"></div>
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['name'] }}" class="h-56 w-full object-cover transition duration-500 group-hover:scale-105" />
                    </div>
                    <div class="relative space-y-4 p-6 pt-4">
                        <span class="inline-block rounded-full bg-white/5 px-3 py-1 text-xs uppercase tracking-[0.35em] text-slate-400">{{ $item['category'] }}</span>
                        <h3 class="text-2xl font-semibold text-white">{{ $item['name'] }}</h3>
                        <p class="text-sm leading-6 text-slate-400">{{ Str::limit(strip_tags($item['description']), 120, '...') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</x-layout>
