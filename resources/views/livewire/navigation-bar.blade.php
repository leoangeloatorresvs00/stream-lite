<nav class="fixed top-0 w-full z-10 shadow-md bg-white dark:bg-gray-800 dark:shadow-lg flex flex-row justify-between items-center">
    <div class="p-4">
        <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="h-8 w-20" />
    </div>
    <div class="py-4 w-full">
        <livewire:search />
    </div>
    <div class="p-4 flex items-center gap-2">
        <livewire:dark-mode />
        <livewire:notification />
        <livewire:profile />
    </div>
</nav>