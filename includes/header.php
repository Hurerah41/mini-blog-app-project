<header class="site-header">
    <div class="header-inner">

        <div class="site-brand">
            <a href="/php-assignments/mini-blog-app/index.php">
                MiniBlog
            </a>
        </div>

        <nav class="site-nav">
            <a href="/php-assignments/mini-blog-app/index.php">Home</a>
            <a href="/php-assignments/mini-blog-app/profile.php">Profile</a>

            <span class="nav-user">
                <?= htmlspecialchars($_SESSION['username']) ?>
            </span>

            <a class="nav-logout"
               href="/php-assignments/mini-blog-app/logout.php">
                Logout
            </a>
            
            <form action="/php-assignments/mini-blog-app/search.php" method="GET">
                <input type="text" name="q" placeholder="Search…" style="padding:4px 8px;font-size:13px;">
            </form>

        </nav>

    </div>
</header>
