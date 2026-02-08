<div class="mb-4 p-6 bg-gradient-to-r {{ $bgClass }} rounded-lg border {{ $borderClass }}">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-center {{ $badgeSize }} {{ $badgeBg }} text-white rounded-full font-bold shadow-xl">
                {!! $rankDisplay !!}
            </div>
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Your Rank</p>
                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $name }}</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Booking</p>
            <p class="text-3xl font-bold {{ $totalColor }}">{{ $totalBookings }}</p>
        </div>
    </div>
    <div class="mt-4 pt-4 border-t {{ $borderClass }}">
        <p class="text-sm text-gray-600 dark:text-gray-400 text-center">
            {!! $message !!}
        </p>
    </div>
</div>
