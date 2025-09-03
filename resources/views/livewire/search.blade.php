<div class="relative w-full md:w-3/4 lg:w-1/2 mx-auto">
    <input type="text" placeholder="Search..." class="w-full pl-10 pr-4 py-2 border rounded-lg bg-gray-50 dark:bg-white dark:text-gray-900 outline-none" wire:model="search" wire:keydown.enter="searchText($event.target.value)"/>
    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
        </svg>
    </div>
</div>