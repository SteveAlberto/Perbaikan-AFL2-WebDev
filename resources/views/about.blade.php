@extends('layouts.app')
@section('title', 'About Jerome Polin')
@section('content')

    <div id="bn-news" class="flex min-h-screen flex-col bg-white dark:bg-white-950">
        <main class="mx-auto w-full max-w-7xl px-4 py-16 md:px-8 md:py-24">
            <div class="mx-auto max-w-3xl text-center">
                <p class="font-mono text-xs tracking-widest text-neutral-600 uppercase dark:text-neutral-400">Tentang Website Ini</p>
                <h1
                    class="mt-3 text-4xl leading-[1.05] font-semibold tracking-tighter text-balance text-neutral-950 focus:outline-hidden sm:text-5xl dark:text-neutral-950">
                    Website ini memperkenalkan Jerome Polin sebagai tokoh inspiratif.</h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg/7 text-pretty text-neutral-600 dark:text-neutral-800">
                    Halaman Home berisi pengenalan singkat tokoh. Halaman Blog berisi tiga tulisan mengenai pendidikan,
    konten, serta karya dan usaha Jerome Polin. Data dirangkum dari Waseda Weekly, The Jakarta Post, Jawa Pos,
    KapanLagi, dan Beritajatim.</p>
                <p class="font-mono mt-6 text-xs tracking-widest text-neutral-600 uppercase dark:text-neutral-400">
                    Profil Pembuat</p>
            </div>

            <div class="mx-auto max-w-7xl mt-6">
            <h2 id="cards-docs-title" class="sr-only">Lumora API documentation</h2>
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-2">
                    <li class="@container">
                    <article
                        class="group relative flex h-full flex-col rounded-xl bg-white p-5 shadow-xs ring-1 ring-neutral-950/10 transition duration-200 ease-out hover:shadow-md hover:ring-neutral-950/20 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-2 has-[a:focus-visible]:outline-zinc-950 motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none @sm:p-6 @md:flex-row @md:gap-4 dark:bg-neutral-900 dark:ring-neutral-800 dark:hover:ring-neutral-700 dark:has-[a:focus-visible]:outline-zinc-50">
                        <div class="mt-5 flex min-w-0 flex-1 flex-col @md:mt-0">
                            <h3 class="pr-7 text-base font-semibold text-neutral-950 dark:text-neutral-50"><a href="#"
                                    class="after:absolute after:inset-0 focus-visible:outline-hidden">Steve Alberto Auwinardi</a></h3>
                            <p class="mt-1 text-sm/6 text-neutral-600 dark:text-neutral-400">Mahasiswa semester 3 yang sedang mempelajari laravel dan menempuh pendidikan di Universitas Ciputra Surabaya jurusan IMT.
                            </p>
                            <p class="mt-auto pt-4 font-mono text-xs text-neutral-600 dark:text-neutral-400">NIM : 2086022510006
                            </p>
                        </div>
                    </article>
                </li>
                <li class="@container">
                    <article
                        class="group relative flex h-full flex-col rounded-xl bg-white p-5 shadow-xs ring-1 ring-neutral-950/10 transition duration-200 ease-out hover:shadow-md hover:ring-neutral-950/20 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-2 has-[a:focus-visible]:outline-zinc-950 motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none @sm:p-6 @md:flex-row @md:gap-4 dark:bg-neutral-900 dark:ring-neutral-800 dark:hover:ring-neutral-700 dark:has-[a:focus-visible]:outline-zinc-50">
                        <div class="mt-5 flex min-w-0 flex-1 flex-col @md:mt-0">
                            <h3 class="pr-7 text-base font-semibold text-neutral-950 dark:text-neutral-50"><a href="#"
                                    class="after:absolute after:inset-0 focus-visible:outline-hidden">Kevin Stello</a></h3>
                            <p class="mt-1 text-sm/6 text-neutral-600 dark:text-neutral-400">Mahasiswa semester 3 yang sedang mempelajari laravel dan menempuh pendidikan di Universitas Ciputra Surabaya jurusan IMT.
                            </p>
                            <p class="mt-auto pt-4 font-mono text-xs text-neutral-600 dark:text-neutral-400">NIM : 2086022510029
                            </p>
                        </div>
                    </article>
                </li>
            </ul>
        </main> 
    </div>
</section>
    @endsection