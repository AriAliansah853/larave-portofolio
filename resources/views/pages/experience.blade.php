<x-layout :profile="$profile" :about="$about" :service="$service">
    <section class="space-y-10">
        <div class="grid gap-8 lg:grid-cols-[0.95fr_0.7fr]">
            <div class="space-y-4">
                <h2 class="text-4xl font-semibold text-white">{{ $heading }}</h2>
                    <p class="max-w-3xl text-sm leading-7 text-slate-400">Timeline karir modern dengan hierarki visual kuat, kartu bersih, dan konteks untuk setiap pencapaian.</p>
                </div>
                <div class="glass-panel rounded-[2rem] border border-white/10 p-8 shadow-[0_30px_80px_-30px_rgba(0,0,0,0.65)]">
                    <p class="text-sm uppercase tracking-[0.35em] text-fuchsia-300">Sorotan pengalaman</p>
                    <p class="mt-4 text-slate-300">Saya membantu tim membangun produk web yang halus dengan performa kuat, kode yang mudah dipelihara, dan sistem desain modern.</p>
        <div class="space-y-6">
            @foreach ($items as $item)
                <article class="glass-panel rounded-[2rem] border border-white/10 p-8 shadow-[0_30px_80px_-30px_rgba(0,0,0,0.65)]">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="text-lg font-semibold text-white">{{ $item['position'] }}</div>
                            <div class="mt-2 text-sm text-slate-400">{{ $item['company'] }}</div>
                        </div>
                        <span class="inline-flex rounded-full bg-white/5 px-4 py-2 text-sm uppercase tracking-[0.35em] text-slate-300">{{ $item['date'] }}</span>
                    </div>
                    <p class="mt-6 text-slate-300">{{ $item['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</x-layout>
