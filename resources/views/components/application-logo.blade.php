<div {{ $attributes }} class="flex items-center justify-center">
    <div class="relative">
        <!-- FoodieHub Logo -->
        <div class="flex items-center space-x-3">
            <!-- Food Icon -->
            <div class="relative">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-utensils text-white text-xl"></i>
                </div>
                <!-- Decorative elements -->
                <div class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-400 rounded-full animate-pulse"></div>
                <div class="absolute -bottom-1 -left-1 w-3 h-3 bg-green-400 rounded-full"></div>
            </div>

            <!-- Text -->
            <div class="flex flex-col">
                <span class="text-2xl font-bold bg-gradient-to-r from-orange-500 to-red-600 bg-clip-text text-transparent">
                    FoodieHub
                </span>
                <span class="text-xs text-gray-500 -mt-1">
                    Delicious • Fresh • Fast
                </span>
            </div>
        </div>

        <!-- Animated background sparkles -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-2 right-2 w-1 h-1 bg-yellow-300 rounded-full animate-ping"></div>
            <div class="absolute bottom-3 left-3 w-1 h-1 bg-orange-300 rounded-full animate-ping" style="animation-delay: 0.5s;"></div>
        </div>
    </div>
</div>
