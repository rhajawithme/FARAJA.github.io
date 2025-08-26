<header>
    <h1><a href="index.php">MyShop</a></h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
        <?php if (isset($_SESSION['user'])): ?>
            <a href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
    <form action="search.php" method="get" style="display:inline;">
        <input type="text" name="q" placeholder="Search..." required>
        <button type="submit">Go</button>
    </form>
</header>
<hr>
