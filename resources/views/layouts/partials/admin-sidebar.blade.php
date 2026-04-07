<div class="px-2 space-y-1">
    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
        Admin Dashboard
    </h2>
    
    <a href="{{ route('admin.dashboard') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('admin.dashboard') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-chart-pie w-6 h-6 mr-3 {{ Route::is('admin.dashboard') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Dashboard
    </a>

    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">
        Property Management
    </h2>

    <a href="{{ route('admin.properties.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('admin.properties.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-building w-6 h-6 mr-3 {{ Route::is('admin.properties.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Properties
    </a>

    <a href="{{ route('admin.properties.create') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('admin.properties.create') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-plus w-6 h-6 mr-3 {{ Route::is('admin.properties.create') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Add Property
    </a>

    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">
        Order Management
    </h2>

    <a href="{{ route('admin.orders.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('admin.orders.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-shopping-cart w-6 h-6 mr-3 {{ Route::is('admin.orders.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Orders
    </a>

    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">
        User Management
    </h2>

    <a href="{{ route('admin.users.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('admin.users.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-users w-6 h-6 mr-3 {{ Route::is('admin.users.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Users
    </a>

    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">
        Messages
    </h2>

    <a href="{{ route('admin.messages.index') }}" 
       class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg transition-colors duration-200
              {{ request()->routeIs('admin.messages.*') ? 'bg-gray-700 text-white' : '' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        Messages
        @if($unreadMessages > 0)
            <span class="ml-auto inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                {{ $unreadMessages }}
            </span>
        @endif
    </a>

    <div class="pt-6 mt-6 border-t border-gray-700">
        <a href="{{ route('welcome') }}" 
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-gray-700 hover:text-white">
            <i class="fas fa-home w-6 h-6 mr-3 text-gray-400 group-hover:text-gray-300"></i>
            Back to Home
        </a>
        
        <a href="{{ route('profile.edit') }}" 
           class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
                  {{ Route::is('profile.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
            <i class="fas fa-user-cog w-6 h-6 mr-3 {{ Route::is('profile.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
            Profile Settings
        </a>
    </div>
</div>