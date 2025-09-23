<button 
    type="submit"
    class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
    onclick="window.location.href='{{ $url }}'">
    <!-- Add Icon -->
    <svg class="w-5 h-5 mr-2 relative top-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 125" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21.7,38.1l54.5-18.4c2.6-0.9,5,1.6,4.2,4.2L61.9,78.3c-0.9,2.6-4.4,3-5.9,0.7L44.3,61.2l20.4-25.1c0.6-0.7-0.1-1.4-0.8-0.8  L38.8,55.7L20.9,43.9C18.6,42.4,19.1,38.9,21.7,38.1z" fill="#ffffff"/>
        <path d="M21.7,38.1l54.5-18.4c2.6-0.9,5,1.6,4.2,4.2L61.9,78.3c-0.9,2.6-4.4,3-5.9,0.7L44.3,61.2l20.4-25.1c0.6-0.7-0.1-1.4-0.8-0.8  L38.8,55.7L20.9,43.9C18.6,42.4,19.1,38.9,21.7,38.1z" fill="#ffffff"/>
    </svg>
        {{ $slot }}
</button>