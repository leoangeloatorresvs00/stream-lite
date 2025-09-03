<div class="relative inline-block">
    @if ($isLogin)
        <button wire:click="$js.showProfileMenu" id="profile" class="flex items-center rounded-full size-7 bg-gray-600"></button>
        <div id="profileMenu" class="absolute right-0 top-6 py-2 w-48 bg-white border dark:border-0 dark:bg-gray-700 dark:text-white rounded-md shadow-lg z-50 transition-all duration-300 ease-out transform scale-95 opacity-0 translate-y-2 pointer-events-none">
            <a href="#" class="block px-4 py-2 hover:bg-gray-200 dark:hover:bg-gray-600">Profile</a>
            <hr class="my-2 border-gray-300 dark:border-gray-600">
            <a href="#" class="block px-4 py-2 hover:bg-gray-200 dark:hover:bg-gray-600">Logout</a>
        </div>
    @else
        <button wire:click="$js.showProfileMenu" id="profile" class="flex items-center rounded-md bg-gray-600 px-4 py-1 text-sm text-white">Login</button>
    @endif
</div>

@script
<script>
    let isDropdownOpen = false;
    const menu = document.getElementById("profileMenu");

    document.addEventListener('isLogin', (event) => {
        console.log(event.detail[0])
    });

    window.addEventListener('click', (event) => {
        if(event.target.id !== 'profile' && isDropdownOpen) {
            showProfileMenu();
        }
    })

    $js('showProfileMenu', () => showProfileMenu())

    function showProfileMenu() {
        menu.classList.toggle("scale-100");
        menu.classList.toggle("opacity-100");
        menu.classList.toggle("translate-y-0");
        menu.classList.toggle("pointer-events-auto");

        isDropdownOpen = !isDropdownOpen;
    }
</script>
@endscript