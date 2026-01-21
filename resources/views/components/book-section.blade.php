@php
$books = [
[
'id' => '1',
'title' => 'Ludruk Jawa Timur dalam Pusaran Zaman',
'author' => 'Henri Supriyanto',
'year' => 2018,
'cover' => 'https://kubuku.id/api/generic/showCover/BK19240',
'description' => 'Buku ini membawa pembaca dalam perjalanan sejarah dan perkembangan seni pertunjukan ludruk, yang
merupakan bagian dari kekayaan budaya Jawa Timur.',
],
[
'id' => '2',
'title' => 'Ludruk Lerok Anyar',
'author' => 'Cak Durasim',
'year' => 2016,
'cover' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&q=80&w=800',
'description' => 'Buku ini memaparkan perjalanan inspiratif seorang pemain Ludruk; Marsam Hidayat, dari Kabupaten
Malang.',
],
[
'id' => '3',
'title' => 'Ludruk sebagai Teater Sosial',
'author' => 'Kasiyanto',
'year' => 2012,
'cover' => 'https://ebooks.gramedia.com/ebook-covers/75449/image_highres/BLK_PPLLJT2022927745.jpg',
'description' => 'Analisis bagaimana Ludruk berfungsi sebagai media kritik sosial dan hiburan di Jawa Timur.',
],
[
'id' => '4',
'title' => 'Srimulat vs Ludruk',
'author' => 'Bambang Yudho',
'year' => 2005,
'cover' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&q=80&w=800',
'description' => 'Studi perbandingan dua raksasa teater komedi Jawa.',
],
];
@endphp

<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-16">
            <h2 class="text-4xl font-serif font-bold text-ludruk-dark mb-4">
                Digital Library
            </h2>
            <p class="text-gray-500">
                Access digitized manuscripts and historical analysis.
            </p>
        </div>

        {{-- Book Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            @foreach ($books as $book)
            <div
                class="flex flex-col sm:flex-row gap-6 p-6 rounded-3xl bg-white border border-gray-100 shadow-xl hover:shadow-2xl transition-shadow">

                {{-- Cover --}}
                <div class="w-full sm:w-1/3 flex-shrink-0 relative overflow-hidden rounded-xl shadow-md">
                    <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }}"
                        class="w-full h-full object-cover aspect-[2/3] hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>

                {{-- Info --}}
                <div class="flex flex-col justify-center">
                    <div class="text-sm text-ludruk-gold font-bold mb-1">
                        {{ $book['year'] }}
                    </div>

                    <h3 class="text-2xl font-serif font-bold text-ludruk-dark mb-2">
                        {{ $book['title'] }}
                    </h3>

                    <p class="text-sm font-medium text-gray-400 mb-4">
                        By {{ $book['author'] }}
                    </p>

                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                        {{ $book['description'] }}
                    </p>

                    <div class="flex gap-3">
                        <button
                            class="flex-1 bg-ludruk-dark text-white py-3 rounded-lg font-bold text-sm hover:bg-black transition flex items-center justify-center gap-2">
                            📖 Read Online
                        </button>

                        <button class="px-4 py-3 border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50">
                            ⬇
                        </button>
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Promo Card --}}
            <div
                class="rounded-3xl bg-ludruk-gold p-8 flex flex-col justify-center items-start relative overflow-hidden shadow-xl lg:col-span-2">

                <div class="absolute right-0 bottom-0 w-64 h-64 bg-white/20 rounded-full blur-3xl -mr-16 -mb-16"></div>

                <h3 class="text-3xl font-serif font-bold text-ludruk-dark mb-4 relative z-10">
                    Contribute to the Archive
                </h3>

                <p class="text-ludruk-dark/80 mb-8 relative z-10 font-medium max-w-2xl">
                    Do you have old recordings, scripts, or photos of Ludruk performances?
                    Help us preserve history for future generations.
                </p>

                <button
                    class="bg-white text-ludruk-dark px-8 py-3 rounded-full font-bold shadow-lg hover:scale-105 transition-transform relative z-10">
                    Upload Materials
                </button>
            </div>

        </div>
    </div>
</div>