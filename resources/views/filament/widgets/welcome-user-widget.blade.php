<div class="relative p-6 rounded-2xl overflow-hidden bg-gradient-to-br from-yellow-200 via-yellow-300 to-yellow-400 shadow-lg transform transition duration-500 hover:scale-105 hover:shadow-2xl">
    <!-- Dekoratif: Bulatan besar -->
    <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full bg-yellow-500 opacity-20 animate-pulse"></div>
    <!-- Dekoratif: Overlay ringan -->
    <div class="absolute top-0 left-0 w-full h-full bg-[conic-gradient(at_top_right,_rgba(255,255,255,0.1),_transparent)]"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
        <!-- Konten greeting -->
        <div>
            <h2 class="text-3xl md:text-4xl font-extrabold mb-2 text-gray-800 dark:text-gray-100 flex items-center space-x-2">
                <!-- Emoji sesuai waktu -->
                @if(str_contains($greeting, 'Pagi')) 🌅
                @elseif(str_contains($greeting, 'Siang')) ☀️
                @elseif(str_contains($greeting, 'Sore')) 🌇
                @else 🌙
                @endif
                <span>{{ $greeting }}, {{ $userName }}!</span>
            </h2>
            <p class="text-gray-700 dark:text-gray-200 text-lg md:text-xl">
                {{ $message }}
            </p>
        </div>

        <!-- Ilustrasi SVG atau icon -->
        <div class="mt-4 md:mt-0 md:ml-6">
            @if(str_contains($greeting, 'Pagi'))
                <img src="https://img.icons8.com/emoji/96/sunrise-emoji.png" alt="Pagi">
            @elseif(str_contains($greeting, 'Siang'))
                <img src="https://img.icons8.com/emoji/96/sun-emoji.png" alt="Siang">
            @elseif(str_contains($greeting, 'Sore'))
                <img src="https://img.icons8.com/emoji/96/sunset-emoji.png" alt="Sore">
@else
    <img src="https://img.icons8.com/emoji/96/new-moon-emoji.png" alt="Malam">
@endif

        </div>
    </div>
</div>
