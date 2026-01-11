<!-- header.php or your header content -->
<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<header>
    <nav class="main-nav">
        <div class="nav-container">
            <div class="logo">
                <a href="/index.php">
                    <i class="fas fa-book"></i>
                    Bibliothèque
                </a>
            </div>
            
            <ul class="nav-menu">
                <li><a href="/index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="/livres/list.php"><i class="fas fa-book-open"></i> Livres</a></li>
                <li><a href="/emprunts/mes_emprunts.php"><i class="fas fa-shopping-bag"></i> Mes emprunts</a></li>
                <li><a href="/wishlist/list.php"><i class="fas fa-heart"></i> Ma wishlist</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="user-menu">
                        <a href="/auth/profile.php" class="user-link">
                            <i class="fas fa-user-circle"></i>
                            <span>Profil</span>
                        </a>
                        <div class="dropdown">
                            <a href="/auth/profile.php"><i class="fas fa-user"></i> Mon profil</a>
                            <a href="/emprunts/mes_emprunts.php"><i class="fas fa-history"></i> Mes emprunts</a>
                            <a href="/wishlist/list.php"><i class="fas fa-heart"></i> Ma wishlist</a>
                            <a href="/auth/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="/auth/login.php" class="login-btn"><i class="fas fa-sign-in-alt"></i> Connexion</a></li>
                <?php endif; ?>
            </ul>
            
            <!-- Mobile menu button -->
            <div class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>
</header>