<button 
    type="submit"
    class="inline-flex items-center justify-center px-2 py-1 border border-transparent text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
    onclick="window.location.href='{{ $url }}'">
    <!-- upgrade Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="21" viewBox="0 0 16 21" fill="none" class='m-2'>
        <path d="M5.68 11.69L8 9.93L10.31 11.69L9.43 8.84L11.75 7H8.91L8 4.19L7.09 7H4.25L6.56 8.84L5.68 11.69ZM16 8C16 3.58 12.42 0 8 0C3.58 0 0 3.58 0 8C0 10.03 0.76 11.87 2 13.28V21L8 19L14 21V13.28C15.2894 11.8235 16.0009 9.94526 16 8ZM8 2C11.31 2 14 4.69 14 8C14 11.31 11.31 14 8 14C4.69 14 2 11.31 2 8C2 4.69 4.69 2 8 2ZM8 17L4 18.02V14.92C5.18 15.6 6.54 16 8 16C9.46 16 10.82 15.6 12 14.92V18.02L8 17Z" fill="#FFFFFF"/>
    </svg>
        {{ $slot }}
</button>
