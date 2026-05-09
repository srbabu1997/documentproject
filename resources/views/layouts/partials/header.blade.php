<header class="header">

    <div class="page-title">
        @yield('title','Dashboard')
    </div>

    <div class="header-right">
        <div class="notification">🔔</div>

        <div class="user">
            
               <span>{{ auth()->user()->name }}</span>
            
            
        </div>
    </div>

</header>
