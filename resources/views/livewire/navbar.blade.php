@php
    $menus = [
        ['name' => 'Home', 'route' => 'home', 'url' => '/', 'icon' => 'fa-house'],
        ['name' => 'About', 'route' => 'about', 'url' => '/about', 'icon' => 'fa-user'],
        ['name' => 'Certificates', 'route' => 'certificates', 'url' => '/certificates', 'icon' => 'fa-certificate'],
        ['name' => 'Projects', 'route' => 'projects', 'url' => '/projects', 'icon' => 'fa-briefcase'],
        ['name' => 'Contact', 'route' => 'contact', 'url' => '/contact', 'icon' => 'fa-envelope'],
    ];
@endphp


<div x-data="{ open: false }">
    <div class="font-bold text-xl flex justify-between items-center py-5">
        <h1>devinity.</h1>
        <button @click="open = !open">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <div x-show="open" class="fixed top-0 bottom-0 right-0 left-0 p-5 z-50 modal-bg">
        <div class="flex justify-between items-start text-xl">
            <img src="images/img.png" alt="profile" class="w-20 h-20 object-cover object-top rounded-full">
            <button @click="open = !open">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="my-5 flex justify-between items-center">
            <h1 class="text-xl font-bold">devinity.</h1>
            <button @click="darkMode = !darkMode" class="w-10 h-10 rounded-full"
                :class="darkMode ? 'bg-neutral-700' : 'bg-gray-200'">
                <i :class="darkMode ? 'fa-regular fa-moon' : 'fa-regular fa-sun'"></i>
            </button>
        </div>

        <hr class="mb-5">

        <div class="flex flex-col gap-3">
            @foreach ($menus as $menu)
                @php $active = request()->routeIs($menu['route']); @endphp
                <a href="{{ $menu['url'] }}">
                    <div class="p-3 rounded-lg flex gap-3 items-center {{ $active ? 'bg-neutral-700/30' : '' }}">
                        <i class="fa-solid {{ $menu['icon'] }}"></i>
                        @if ($active)
                            <h1>{{ $menu['name'] }}</h1>
                        @else
                            <p>{{ $menu['name'] }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <hr class="my-5">

        <p class="text-center">&copy; 2025 devinity. All rights reserved.</p>
    </div>

</div>
