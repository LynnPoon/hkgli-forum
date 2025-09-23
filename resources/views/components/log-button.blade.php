<button 
    type="submit"
    class="inline-flex items-center px-4 py-2 mt-3 mr-6 border border-transparent text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 float-right"
    onclick="window.location.href='{{ $url }}'">
    <!-- login Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 12h12m0 0l-3-3m3 3l-3 3M6 5h9a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2z" />
      </svg>
    {{ $slot }}
</button>