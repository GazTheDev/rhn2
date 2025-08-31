<div x-data="{ open: false }" x-show="open" @keydown.escape.window="open = false" @modal-open.window="open = true" style="display: none;"
    class="fixed inset-0 z-50 overflow-y-auto">
    
    <div x-show="open" x-transition.opacity.duration.300ms class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>

    <div x-show="open" x-transition.opacity.duration.300ms x-transition.scale.duration.300ms
        class="relative mx-auto mt-20 p-8 bg-white rounded-lg shadow-xl max-w-lg">
        
        <button @click="open = false" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="text-center">
            <h3 class="text-3xl font-bold text-gray-900 mb-4">Join the Railhead Community!</h3>
            <p class="text-gray-600 mb-6">
                Sign up to get the latest news on Train Sim World & Train Simulator Classic delivered directly to your inbox.
            </p>
            
            <a href="{{ route('register') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105">
                Create Your Free Account
            </a>
        </div>
    </div>
</div>