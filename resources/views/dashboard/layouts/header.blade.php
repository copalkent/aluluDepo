<header>
    <div class="header-content">
        <div class="logo">
            <div class="logo-text">
                <h1>Team Alulur Tinigom</h1>
                <p style="font-size: 1rem">MADE BY: KENT</p>
            </div>
        </div>
        
        <div class="header-actions">
            <?php
                // Check if admin is logged in using session (like original code)
                $is_admin = session()->has('admin_logged_in');
            ?>
            
            @if ($is_admin)
                <div class="admin-controls">
                    <a href="{{ route('members.create') }}" class="btn">Add Member</a>
                    <a href="{{ route('members.edit') }}" class="btn">Update Status</a>
                    <a href="{{ route('logout') }}" class="btn logout">Logout</a>
                </div>
                <!-- Admin-only navigation -->
                <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
                <a href="{{ route('reports') }}" class="nav-item">Reports</a>
                <a href="{{ route('settings') }}" class="nav-item">Settings</a>
            @else
                <a href="{{ route('login') }}" class="btn login-btn">Admin Login</a>
            @endif
            <a href="{{ route('about') }}" class="nav-item">About</a>
        </div>
        
        <div class="hamburger">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
        
        <div class="nav-menu">
            <?php
                // Check if admin is logged in using session (like original code)
                $is_admin = session()->has('admin_logged_in');
            ?>
            
            @if ($is_admin)
                <div class="admin-controls">
                    <a href="{{ route('members.create') }}" class="btn">Add Member</a>
                    <a href="{{ route('members.edit') }}" class="btn">Update Status</a>
                    <a href="{{ route('logout') }}" class="btn logout">Logout</a>
                </div>
                <!-- Admin-only navigation -->
                <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
                <a href="{{ route('reports') }}" class="nav-item">Reports</a>
                <a href="{{ route('settings') }}" class="nav-item">Settings</a>
            @else
                <a href="{{ route('login') }}" class="btn login-btn">Admin Login</a>
            @endif
            <a href="{{ route('about') }}" class="nav-item">About</a>
        </div>
    </div>
</header>