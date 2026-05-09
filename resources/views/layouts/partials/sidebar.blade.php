<aside class="sidebar">

    <div class="sidebar-top">
        <div class="logo">
            <span>Admin Panel</span>
        </div>

        <nav class="nav-links">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('documents.index') }}"
               class="{{ request()->routeIs('documents.*') ? 'active' : '' }}">
                Documents
            </a>

            <a href="{{ route('orders.index') }}"
               class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                Orders
            </a>
           <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
    Profile Update
</a>



        </nav>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
    </div>

</aside>
