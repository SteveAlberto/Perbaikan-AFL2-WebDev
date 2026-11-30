@extends('layouts.app')
@section('title', 'Home Jerome Polin')
@section('content')
<section aria-labelledby="hero-split-title"
    class="relative isolate overflow-hidden bg-white px-4 py-16 md:px-8 md:py-24 dark:bg-neutral-950">
    <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div class="max-w-2xl">
            <p class="font-mono text-xs tracking-widest text-neutral-600 uppercase dark:text-neutral-400">YouTuber, penulis, dan pengusaha asal Indonesia</p>
            <h1 id="hero-split-title"
                class="mt-4 text-4xl leading-[1.05] font-semibold tracking-tighter text-balance text-neutral-950 sm:text-5xl xl:text-6xl dark:text-neutral-50">
                Jerome Polin Sijabat</h1>
            <p class="mt-6 text-lg/7 text-pretty text-neutral-600 dark:text-neutral-400">Lulusan Matematika Terapan Waseda University, Jepang (2022) yang dikenal luas lewat kanal YouTube Nihongo Mantappu
    sejak Desember 2017 dengan sekitar 10 juta subscriber dan salam khas "Mantappu Jiwa!". Selain aktif sebagai kreator
    konten, ia juga merupakan penulis buku Mantappu Jiwa serta masuk daftar Forbes 30 Under 30 Asia 2021.</p>
            <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                <a href="/blog"
                    class="group inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-lg bg-zinc-950 px-5 text-[15px] font-medium whitespace-nowrap text-white shadow-xs transition-colors duration-150 hover:bg-zinc-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 active:translate-y-px disabled:cursor-not-allowed dark:bg-zinc-50 dark:text-zinc-950 dark:hover:bg-zinc-200 dark:focus-visible:outline-zinc-50">Lihat Perjalanan Jerome<svg
                        class="size-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 motion-reduce:transition-none"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" /></svg></a>
            </div>
        </div>

        <figure class="relative">
            <div class="aspect-4/3 overflow-hidden rounded-2xl bg-neutral-100 dark:bg-neutral-800">
                <img src="images/jerome.webp"
                    alt="A woman working on a laptop at a garden table on a sunny terrace, a cup of coffee beside her"
                    class="size-full object-cover" />
            </div>
        </figure>
    </div>
</section>
@endsection