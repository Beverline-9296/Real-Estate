<div class="px-2 space-y-1">
    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
        Customer Dashboard
    </h2>
    
    <a href="{{ route('dashboard') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('dashboard') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-chart-pie w-6 h-6 mr-3 {{ Route::is('dashboard') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Dashboard
    </a>

    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">
        Shopping
    </h2>

    <a href="{{ route('properties.prodashboard') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('properties.prodashboard') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-building w-6 h-6 mr-3 {{ Route::is('properties.prodashboard') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Browse Properties
    </a>

    <a href="{{ route('favorites.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('favorites.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-heart w-6 h-6 mr-3 {{ Route::is('favorites.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Favorites
    </a>

    <a href="{{ route('cart.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('cart.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-shopping-cart w-6 h-6 mr-3 {{ Route::is('cart.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Cart
    </a>

    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">
        Orders & Payments
    </h2>

    <a href="{{ route('orders.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('orders.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-file-invoice w-6 h-6 mr-3 {{ Route::is('orders.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        My Orders
    </a>

    <a href="{{ route('transactions.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('transactions.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-exchange-alt w-6 h-6 mr-3 {{ Route::is('transactions.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Transactions
    </a>

    <h2 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">
        Communication
    </h2>

    <a href="{{ route('messages.index') }}" 
       class="group flex items-center px-3 py-2 text-sm font-medium rounded-md 
              {{ Route::is('messages.*') ? 'bg-gray-700 text-emerald-400' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
        <i class="fas fa-envelope w-6 h-6 mr-3 {{ Route::is('messages.*') ? 'text-emerald-400' : 'text-gray-400 group-hover:text-gray-300' }}"></i>
        Messages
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