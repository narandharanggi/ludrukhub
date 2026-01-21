@php
$experiences = [
[
'title' => 'Penari',
'role' => 'Penari',
'description' => 'Bukan sekadar gerak, tapi soal rasa.',
'long' => 'Lebih dari sekadar gerakan, Tari Remo adalah soal jiwa. Rasakan irama gamelan dan setiap hentakan kaki.',
'image' => '../stage-vr.png',
'accent' => 'text-green-400',
],
[
'title' => 'The Historian',
'role' => 'Sejarah',
'description' => 'Travel back to 1933.',
'long' => 'Saksikan kembali pertunjukan legendaris Cak Durasim di tobong tahun 1933.',
'image' => 'https://images.unsplash.com/photo-1580130601275-fa1006509650',
'accent' => 'text-yellow-400',
],
[
'title' => 'The Spectator',
'role' => 'Penonton',
'description' => 'Front-row village celebration.',
'long' => 'Duduk bersama penonton virtual dan rasakan semangat Guyub Rukun.',
'image' => 'https://images.unsplash.com/photo-1514525253440-b39345208668',
'accent' => 'text-pink-400',
],
];

$active = $experiences[0];
@endphp

<div class="py-24 bg-ludruk-dark relative overflow-hidden min-h-screen flex flex-col justify-center">

    {{-- Background decoration --}}
    <div class="absolute top-0 right-0 w-2/3 h-full bg-gradient-to-l from-white/5 to-transparent"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-ludruk-red rounded-full blur-[120px] opacity-20"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="flex flex-col lg:flex-row items-center gap-16">

            {{-- LEFT COLUMN --}}
            <div class="flex-1 text-left space-y-8 text-white">

                <div
                    class="inline-flex items-center px-4 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-bold uppercase">
                    🥽 Pengalaman Belajar Menggunakan VR
                </div>

                <h2 class="text-5xl md:text-6xl font-serif font-black leading-none">
                    Menjadi <br>
                    <span class="{{ $active['accent'] }}">
                        {{ $active['title'] }}
                    </span>
                </h2>

                <p class="text-gray-400 text-lg leading-relaxed max-w-xl border-l-4 border-white/10 pl-6">
                    {{ $active['long'] }}
                </p>

                <div class="flex f