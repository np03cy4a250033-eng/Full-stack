<header class="site-header">
    <h1 class="logo">Student Learning Resource Platform</h1>
    <p class="tagline">Learn. Practice. Grow.</p>
</header>

<nav class="site-nav">
    <ul>
        <li><a href="index.php#home">Home</a></li>
        <li><a href="index.php#resources">Resources</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="add.php">Add Resource</a></li>
        <li><a href="index.php#about">About</a></li>
        @if ($username)
            <li><span class="nav-user">Hello, {{ $username }}</span></li>
            <li><a href="logout.php">Logout</a></li>
        @else
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        @endif
    </ul>
</nav>
