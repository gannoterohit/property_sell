<div class="bottom-nav lg:hidden fixed bottom-0 left-0 right-0 z-[1000] flex justify-between items-center apna-bottom-nav">
    <!-- 1. Home -->
    <a href="{{ route('home') }}" class="bottom-nav-item flex flex-col items-center justify-center w-full h-full {{ Route::is('home') ? 'active' : '' }}" data-nav="home">
        <i class="fas fa-home nav-icon"></i>
        <span class="nav-label">Home</span>
    </a>

    <!-- 2. Rent / Agencies (Module-Aware) -->
    @if(\App\Models\Setting::isBrokerModuleEnabled())
        <a href="{{ route('agencies.index') }}" class="bottom-nav-item flex flex-col items-center justify-center w-full h-full {{ Route::is('agencies.*', 'agency.*') ? 'active' : '' }}" data-nav="agencies">
            <i class="fas fa-building-user nav-icon"></i>
            <span class="nav-label">Agencies</span>
        </a>
    @elseif(\App\Models\Setting::isRentEnabled())
        <a href="{{ route('rooms.index', ['purpose' => 'rent']) }}" class="bottom-nav-item flex flex-col items-center justify-center w-full h-full {{ Route::is('rooms.index') ? 'active' : '' }}" data-nav="rent">
            <i class="fas fa-key nav-icon"></i>
            <span class="nav-label">Rent</span>
        </a>
    @endif

    <!-- 3. Map Search -->
    @if(\App\Models\Setting::isRentEnabled() || \App\Models\Setting::isSellEnabled())
        <a href="{{ route('rooms.map') }}" class="bottom-nav-item flex flex-col items-center justify-center w-full h-full {{ Route::is('rooms.map') ? 'active' : '' }}" data-nav="map">
            <i class="fas fa-map-location-dot nav-icon"></i>
            <span class="nav-label">Map</span>
        </a>
    @endif

    <!-- 4. Reads (Blog) -->
    <a href="{{ route('blogs.index') }}" class="bottom-nav-item flex flex-col items-center justify-center w-full h-full {{ Route::is('blogs.*') ? 'active' : '' }}" data-nav="reads">
        <i class="{{ Route::is('blogs.*') ? 'fas' : 'far' }} fa-newspaper nav-icon"></i>
        <span class="nav-label">Blog</span>
    </a>

    <!-- 5. Account / Login -->
    @auth
        @if((Auth::user()->role !== 'owner' || \App\Models\Setting::isOwnerModuleEnabled())
            && (Auth::user()->role !== 'colony_owner' || (\App\Models\Setting::isColoniesEnabled() && \App\Models\Setting::isColonyOwnerModuleEnabled())))
            @php
                $accountRoute = match (Auth::user()->role) {
                    'broker' => route('agent.dashboard'),
                    'owner'  => route('owner.dashboard'),
                    'colony_owner' => route('colony-owner.dashboard'),
                    'admin'  => route('admin.dashboard'),
                    default  => route('profile.edit'),
                };
                $isAccountActive = Route::is('dashboard', 'agent.*', 'owner.*', 'colony-owner.*', 'admin.*') || (Auth::user()->role === 'user' && Route::is('profile.edit'));
            @endphp
            <a href="{{ $accountRoute }}" class="bottom-nav-item flex flex-col items-center justify-center w-full h-full {{ $isAccountActive ? 'active' : '' }}" data-nav="account">
                <i class="{{ $isAccountActive ? 'fas' : 'far' }} fa-user-circle nav-icon"></i>
                <span class="nav-label">Account</span>
            </a>
        @endif
    @else
        <button type="button" data-auth-trigger="login" class="bottom-nav-item flex flex-col items-center justify-center w-full h-full bg-transparent border-0 p-0 {{ Route::is('login') ? 'active' : '' }}" data-nav="account">
            <i class="far fa-user-circle nav-icon"></i>
            <span class="nav-label">Login</span>
        </button>
    @endauth
</div>
