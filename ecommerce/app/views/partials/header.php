<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">

                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Hexashop">
                    </a>

                    <ul class="nav">
                        <li>
                            <a href="/" class="active">Accueil</a>
                        </li>

                        <?php foreach ($categories as $c): ?>
                            <li>
                                <a href="/categorie/<?= (int)$c['id'] ?>">
                                    <?= h($c['nom']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>

                        <li>
                            <a href="/admin/produits">Administration</a>
                        </li>
                    </ul>

                    <a class="menu-trigger">
                        <span>Menu</span>
                    </a>

                </nav>
            </div>
        </div>
    </div>
</header>