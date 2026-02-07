<nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <span>АгроДеталь</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Переключить навигацию">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                $nav_items = [
                    'index.php' => 'Главная',
                    'about.php' => 'О компании',
                    'services.php' => 'Услуги',
                    'portfolio.php' => 'Портфолио',
                    'contacts.php' => 'Контакты'
                ];
                foreach ($nav_items as $page => $title) {
                    $is_active = ($current_page == $page) ? 'active' : '';
                    echo '<li class="nav-item">';
                    echo '<a class="nav-link ' . $is_active . '" href="' . $page . '">' . $title . '</a>';
                    echo '</li>';
                }
                ?>
            </ul>
        </div>
    </div>
</nav>