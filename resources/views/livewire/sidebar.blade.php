@php
    $menus = [
        ['name' => 'Home', 'route' => 'home', 'url' => '/', 'icon' => 'fa-house'],
        ['name' => 'About', 'route' => 'about', 'url' => '/about', 'icon' => 'fa-user'],
        ['name' => 'Certificates', 'route' => 'certificates', 'url' => '/certificates', 'icon' => 'fa-certificate'],
        ['name' => 'Projects', 'route' => 'projects', 'url' => '/projects', 'icon' => 'fa-briefcase'],
        ['name' => 'Contact', 'route' => 'contact', 'url' => '/contact', 'icon' => 'fa-envelope'],
    ];
@endphp

<div>
    <img src="images/img.png" alt="profile"
        class="w-28 h-28 rounded-full mx-auto mb-5 border-2 border-neutral-500 object-cover object-top">
    <div class="text-center">
        <h1 class="text-xl">devinity.</h1>
        <div>
            <button @click="darkMode = !darkMode"
                class="mt-3 w-10 h-10 rounded-full transition-all duration-200 shadow-lg hover:scale-110 cursor-pointer"
                :class="darkMode ? 'bg-neutral-700' : 'bg-gray-200'">
                <i :class="darkMode ? 'fa-regular fa-moon' : 'fa-regular fa-sun'"></i>
            </button>
        </div>
    </div>

    <hr class="my-5">

    <div class="flex flex-col gap-3">
        @foreach ($menus as $menu)
            @php $active = request()->routeIs($menu['route']); @endphp
            <a href="{{ $menu['url'] }}">
                <div
                    class="p-3 rounded-lg flex gap-3 items-center {{ $active ? 'bg-neutral-700/30' : 'hover:bg-neutral-700/30 hover:scale-105 transition-all duration-200' }}">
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
