<div>
    @for ($i = 0; $i < 2; $i++)
        @if ($i < 3)
            <div class="border rounded-md m-3 px-4 py-2 dark:bg-gray-600 dark:border-0">
                <div class="flex justify-between items-center my-2">
                    <h3 class="text-lg font-bold">Card Title</h3>
                    <p class="text-xs">now</p>
                </div>
                <p class="text-xs line-clamp-2">
                Card description goes here. Lorem ipsum dolor sit amet consectetur
                adipisicing elit. Similique distinctio fugit praesentium eius
                nisi, dolorum pariatur quia necessitatibus reprehenderit, neque
                asperiores nihil ex? Non distinctio iure deserunt repudiandae?
                Perspiciatis, vel.
                </p>
            </div>
        @endif
       
        @if($i >= 3)
            <div class="border rounded-md m-3 px-4 py-2">
                <button class="text-xs w-full">View More</button>
            </div>
            @break
        @endif
    @endfor

    @if ($i == 0)
        <div class="text-center">
            <h2 class="text-md font-semibold py-10">No unread notifications</h2>
        </div>
    @endif
</div>
