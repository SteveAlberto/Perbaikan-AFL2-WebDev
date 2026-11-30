@extends('layouts.app')
@section('title', 'Blog Jerome Polin')
@section('content')
<div class='cards'>



<section aria-labelledby="cards-docs-title" class="mt-6 px-4 md:px-8">
    <div class="mx-auto max-w-7xl">
        <h2 id="cards-docs-title" class="sr-only">Lumora API documentation</h2>
        <p class="font-mono text-xs text-center tracking-widest text-neutral-600 uppercase dark:text-neutral-400">Isi Blog Ini</p>
        <p class="font-semibold mt-4 mx-auto max-w-3xl text-center text-4xl text-pretty text-neutral-600 dark:text-neutral-800">Perjalanan Jerome Polin</p>
        <ul class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li class="@container">
                <article
                    class="group relative flex h-full flex-col rounded-xl bg-white p-5 shadow-xs ring-1 ring-neutral-950/10 transition duration-200 ease-out hover:shadow-md hover:ring-neutral-950/20 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-2 has-[a:focus-visible]:outline-zinc-950 motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none @sm:p-6 @md:flex-row @md:gap-4 dark:bg-neutral-900 dark:ring-neutral-800 dark:hover:ring-neutral-700 dark:has-[a:focus-visible]:outline-zinc-50">
                    <div class="mt-5 flex min-w-0 flex-1 flex-col @md:mt-0">
                        <h3 class="pr-7 text-base font-semibold text-neutral-950 dark:text-neutral-50"><a href="#"
                                class="after:absolute after:inset-0 focus-visible:outline-hidden">Dari Surabaya ke Waseda</a></h3>
                        <p class="mt-1 text-sm/6 text-neutral-600 dark:text-neutral-400">Jerome lahir di Jakarta pada 2 Mei 1998 dan besar di Surabaya. Ia bersekolah di Intan Permata Hati lalu SMA Negeri 5 Surabaya, kemudian kuliah Matematika Terapan di Waseda University, Jepang, dan lulus pada 2022.</p>
                        <p class="mt-auto pt-4 font-mono text-xs text-neutral-600 dark:text-neutral-400">Pendidikan
                        </p>
                    </div>
                </article>
            </li>
            <li class="@container">
                <article
                    class="group relative flex h-full flex-col rounded-xl bg-white p-5 shadow-xs ring-1 ring-neutral-950/10 transition duration-200 ease-out hover:shadow-md hover:ring-neutral-950/20 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-2 has-[a:focus-visible]:outline-zinc-950 motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none @sm:p-6 @md:flex-row @md:gap-4 dark:bg-neutral-900 dark:ring-neutral-800 dark:hover:ring-neutral-700 dark:has-[a:focus-visible]:outline-zinc-50">
                    <div class="mt-5 flex min-w-0 flex-1 flex-col @md:mt-0">
                        <h3 class="pr-7 text-base font-semibold text-neutral-950 dark:text-neutral-50"><a href="#"
                                class="after:absolute after:inset-0 focus-visible:outline-hidden">Nihongo Mantappu</a></h3>
                        <p class="mt-1 text-sm/6 text-neutral-600 dark:text-neutral-400">Kanal ini dibuat pada Desember 2017 saat Jerome kuliah di Jepang. Isinya matematika, bahasa dan budaya Jepang, serta cerita hidupnya. Kanal meraih Silver Play Button (2018), Gold (2019), dan Diamond (2023), dengan sekitar 10 juta subscriber.
                        </p>
                        <p class="mt-auto pt-4 font-mono text-xs text-neutral-600 dark:text-neutral-400">Konten
                        </p>
                    </div>
                </article>
            </li>
            <li class="@container">
                <article
                    class="group relative flex h-full flex-col rounded-xl bg-white p-5 shadow-xs ring-1 ring-neutral-950/10 transition duration-200 ease-out hover:shadow-md hover:ring-neutral-950/20 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-2 has-[a:focus-visible]:outline-zinc-950 motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none @sm:p-6 @md:flex-row @md:gap-4 dark:bg-neutral-900 dark:ring-neutral-800 dark:hover:ring-neutral-700 dark:has-[a:focus-visible]:outline-zinc-50">
                    <div class="mt-5 flex min-w-0 flex-1 flex-col @md:mt-0">
                        <h3 class="pr-7 text-base font-semibold text-neutral-950 dark:text-neutral-50"><a href="#"
                                class="after:absolute after:inset-0 focus-visible:outline-hidden">Buku, Penghargaan, dan Bisnis</a></h3>
                        <p class="mt-1 text-sm/6 text-neutral-600 dark:text-neutral-400">Bukunya, Mantappu Jiwa (Gramedia, 2019), meraih IKAPI Awards 2020 kategori Rookie of the Year. Pada April 2021 ia dan kakaknya, Jehian, masuk Forbes 30 Under 30 Asia. Usahanya antara lain Q&A Group, Mantappu Corp, dan Menantea, yang menutup seluruh gerainya pada 25 April 2026.
                        </p>
                        <p class="mt-auto pt-4 font-mono text-xs text-neutral-600 dark:text-neutral-400">Karya dan Usaha
                        </p>
                    </div>
                </article>
            </li>
        </ul>
    </div>
</section>
@endsection