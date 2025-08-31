<div x-data="{ open: !localStorage.getItem('cookieConsent') }" x-init="$watch('open', value => { if (!value) localStorage.setItem('cookieConsent', 'true') })" 
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="transform opacity-0 translate-y-4"
    x-transition:enter-end="transform opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="transform opacity-100 translate-y-0"
    x-transition:leave-end="transform opacity-0 translate-y-4"
    class="fixed bottom-0 left-0 right-0 z-50 p-4 bg-gray-800 text-white shadow-lg">

    <div class="container mx-auto flex flex-col md:flex-row items-center justify-between">
        <p class="text-sm text-center md:text-left mb-2 md:mb-0">
            This website uses cookies to ensure you get the best experience on our site.
            <a href="/privacy-policy" class="text-indigo-400 hover:text-indigo-300 underline">Learn more</a>.
        </p>
        <div class="flex space-x-2">
            <button @click="open = false" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md transition duration-200">
                Accept
            </button>
            <button @click="open = false" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md transition duration-200">
                Decline
            </button>
        </div>
    </div>
</div>