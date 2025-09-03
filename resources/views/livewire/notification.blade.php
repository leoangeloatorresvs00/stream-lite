<div class="relative inline-block">
    <button wire:click="$js.showNotificationMenu" class="flex items-center space-x-2 focus:outline-none">
        <svg id="notification-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>
    </button>
    <div id="notificationMenu" class="absolute -right-2 top-4 py-2 w-96 bg-white border dark:border-0 dark:bg-gray-700 dark:text-white rounded-md shadow-lg z-50 transition-all duration-300 ease-out transform scale-95 opacity-0 translate-y-2 pointer-events-none">
        <div class="px-4 py-2">
            <h2 class="text-2xl font-bold">Notifications</h2>
        </div>
        <hr class="mx-2">
        <livewire:notification-card />
    </div>
</div>

@script
<script>
    let isDropdownOpen = false;
    const menu = document.getElementById("notificationMenu");

    window.addEventListener('click', (event) => {
        if(event.target.id !== 'notification-icon' && isDropdownOpen) {
            showNotificationMenu();
        }
    })

    $js('showNotificationMenu', () => showNotificationMenu())

    function showNotificationMenu() {
        menu.classList.toggle("scale-100");
        menu.classList.toggle("opacity-100");
        menu.classList.toggle("translate-y-0");
        menu.classList.toggle("pointer-events-auto");

        isDropdownOpen = !isDropdownOpen;
    }
</script>
@endscript