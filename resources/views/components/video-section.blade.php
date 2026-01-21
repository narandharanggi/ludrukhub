@php
$videos = [
[
'id' => '1',
'title' => 'Lakon Sarip Tambak Oso',
'thumbnail' => 'https://i.ytimg.com/vi/mWY1gNAEbKg/maxresdefault.jpg',
'duration' => '1:45:00',
'views' => '12K',
'category' => 'Performance',
],
[
'id' => '2',
'title' => 'Lakon Gugurnya Pangeran Purbaya',
'thumbnail' => 'https://i.ytimg.com/vi/ST2iXIs2weo/hqdefault.jpg',
'duration' => '45:20',
'views' => '8.5K',
'category' => 'Performance',
],
[
'id' => '3',
'title' => 'Cerita Lakon Impian Bersama Herlinda',
'thumbnail' => 'https://i.ytimg.com/vi/h_sYjQdInfw/hqdefault.jpg',
'duration' => '22:15',
'views' => '3K',
'category' => 'Documentary',
],
];
@endphp

<div class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-end mb-12">
            <div>
                <h2 class="text-4xl font-serif font-bold text-ludruk-dark mb-4">
                    Featured Performances
                </h2>
                <p class="text-gray-500 max-w-xl">
                    Watch the masters of improvisation and storytelling bring East Javanese legends to life.
                </p>
            </div>

            <div class="flex gap-2 mt-4 md:mt-0">
                @foreach (['All', 'Performance', 'Documentary'] as $cat)
                <button
                    class="px-4 py-2 rounded-lg text-sm font-semibold bg-white border border-gray-200 text-gray-600 hover:bg-ludruk-red hover:text-white hover:border-ludruk-red transition-colors">
                    {{ $cat }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Video Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($videos as $video)
            <div
                class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">

                <div class="relative aspect-video">
                    <img src="{{ $video['thumbnail'] }}" alt="{{ $video['title'] }}" class="w-full h-full object-cover">

                    <div
                        class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <div
                            class="w-14 h-14 bg-ludruk-red rounded-full flex items-center justify-center pl-1 shadow-lg transform scale-90 group-hover:scale-100 transition-transform">
                            ▶
                        </div>
                    </div>

                    <div class="absolute bottom-3 right-3 bg-black/70 text-white text-xs px-2 py-1 rounded font-mono">
                        {{ $video['duration'] }}
                    </div>
                </div>

                <div class="p-6">
                    <span class="text-xs font-bold text-ludruk-red uppercase tracking-wide bg-red-50 px-2 py-1 rounded">
                        {{ $video['category'] }}
                    </span>

                    <h3
                        class="font-serif font-bold text-xl text-ludruk-dark mt-2 mb-2 group-hover:text-ludruk-red transition-colors">
                        {{ $video['title'] }}
                    </h3>

                    <div class="flex items-center gap-4 text-gray-400 text-sm mt-4 border-t border-gray-100 pt-4">
                        <span>👁 {{ $video['views'] }}</span>
                        <span>⏱ Added recently</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>