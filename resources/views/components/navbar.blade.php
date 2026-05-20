<nav class="site-nav">
    <div class="brand">
        <a href="{{ route('home') }}">{{ config('app.name', 'Furniture Shop') }}</a>
    </div>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ Route::currentRouteName() === 'home' ? 'active' : '' }}">Welcome</a></li>
        <li><a href="{{ route('about') }}" class="{{ Route::currentRouteName() === 'about' ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('menu') }}" class="{{ Route::currentRouteName() === 'menu' ? 'active' : '' }}">Menu</a></li>
        <li><a href="{{ route('contact') }}" class="{{ Route::currentRouteName() === 'contact' ? 'active' : '' }}">Contact</a></li>
    </ul>
</nav>