@php
$featuredVideo = [
'title' => 'Lakon Sarip Tambak Oso',
'thumbnail' => 'https://i.ytimg.com/vi/mWY1gNAEbKg/maxresdefault.jpg',
'category' => 'Performance',
];

$secondaryVideo = [
'title' => 'Lakon Gugurnya Pangeran Purbaya',
'thumbnail' => 'https://i.ytimg.com/vi/ST2iXIs2weo/hqdefault.jpg',
];

$bookCount = 103;
@endphp

{{-- ================= HERO SECTION ================= --}}
<div class="relative overflow-hidden bg-white pt-10 pb-20 lg:pt-16 lg:pb-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-serif font-black text-ludruk-dark tracking-tight mb-8 leading-tight">
                Belajar Budaya Ludruk <br />
                <span class="relative inline-block">
                    <span class="relative z-10 text-ludruk-red">di Era Digital</span>
                    <span class="absolute bottom-2 left-0 w-full h-4 bg-ludruk-gold/30 -z-0 skew-x-12"></span>
                </span>
            </h1>

            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500 leading-relaxed">
                Sebuah inisiatif untuk melestarikan seni pertunjukan Jawa Timur melalui
                literasi digital, dokumentasi video, dan pengalaman imersif.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('vr') }}"
                    class="px-8 py-4 rounded-full bg-ludruk-dark text-white font-bold text-lg hover:bg-black transition-all hover:scale-105 shadow-xl">
                    Masuk ke VR →
                </a>

                <a href="{{ route('videos') }}"
                    class="px-8 py-4 rounded-full bg-white text-ludruk-red border-2 border-ludruk-red font-bold text-lg hover:bg-red-50 transition-all">
                    ▶ Lihat Koleksi Video
                </a>
            </div>
        </div>

        {{-- Visual Grid --}}
        <div class="mt-20 grid grid-cols-12 gap-4 h-96 md:h-[500px]">

            <a href="{{ route('videos') }}"
                class="col-span-12 md:col-span-5 h-full relative group overflow-hidden rounded-[2rem] shadow-2xl">
                <img src="{{ $featuredVideo['thumbnail'] }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                <div
                    class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent p-8 flex flex-col justify-end">
                    <span class="text-ludruk-gold italic">{{ $featuredVideo['category'] }}</span>
                    <h3 class="text-white text-2xl font-bold">{{ $featuredVideo['title'] }}</h3>
                </div>
            </a>

            <div class="col-span-12 md:col-span-4 flex flex-col gap-4">
                <a href="{{ route('videos') }}" class="flex-1 rounded-[2rem] overflow-hidden shadow-xl group">
                    <img src="{{ $secondaryVideo['thumbnail'] }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute bottom-4 left-4 text-white font-bold">
                        {{ $secondaryVideo['title'] }}
                    </div>
                </a>

                <a href="{{ route('videos') }}"
                    class="flex-1 bg-ludruk-gold rounded-[2rem] p-6 font-bold hover:bg-yellow-400 transition">
                    Cari Kategori →
                </a>
            </div>

            <a href="{{ route('books') }}"
                class="col-span-12 md:col-span-3 bg-ludruk-red rounded-[2rem] text-white p-8 flex flex-col items-center justify-center hover:-translate-y-1 transition">
                <h3 class="text-4xl font-serif font-bold">{{ $bookCount }}+</h3>
                <p>Buku yang Terekam</p>
            </a>

        </div>
    </div>
</div>

{{-- ================= VR INTRO (MERGED) ================= --}}
<div class="py-24 bg-ludruk-dark relative overflow-hidden">

    <div class="absolute top-0 right-0 w-1/2 h-full bg-ludruk-red/5 skew-x-12 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20">

            <div class="flex-1 space-y-8 text-center md:text-left text-white">
                <div
                    class="inline-flex items-center px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-bold uppercase">
                    📦 WebXR Ready
                </div>

                <h2 class="text-4xl md:text-6xl font-serif font-black">
                    Pengalaman Imersif
                </h2>

                <p class="text-gray-400 text-lg max-w-xl mx-auto md:mx-0">
                    Ludruk bukan sekadar tontonan masa lalu, tapi cermin kehidupan kita hari ini.
                    Lewat teknologi VR, kamu bisa menyelami seni, dialog, dan emosi secara mendalam.
                </p>

                <a href="{{ route('vr') }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-white text-ludruk-dark rounded-full font-bold text-lg hover:bg-ludruk-gold transition shadow-lg">
                    Masuk ke VR →
                </a>
            </div>

            <div class="flex-1 max-w-md">
                <a href="{{ route('vr') }}" class="relative block group">
                    <div
                        class="absolute inset-0 bg-ludruk-gold rounded-[2rem] rotate-6 group-hover:rotate-3 opacity-20 transition">
                    </div>
                    <div class="relative rounded-[2rem] overflow-hidden shadow-2xl aspect-[4/5]">
                        <img src="https://images.unsplash.com/photo-1617802690992-15d93263d3a9?auto=format&fit=crop&q=80&w=800"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent p-8 flex justify-end">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                🥽
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>