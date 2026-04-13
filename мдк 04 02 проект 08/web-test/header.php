<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Моё Портфолио'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Навигация -->
    <header class="main-header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">
                    <span class="logo-icon"><i class="fas fa-code"></i></span>
                    <span class="logo-text">Portfolio<span class="logo-dot">.</span></span>
                </a>
                
                <ul class="nav-menu">
                    <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> Главная
                    </a></li>
                    <li><a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">
                        <i class="fas fa-user"></i> Обо мне
                    </a></li>
                    <li><a href="projects.php" class="<?php echo $current_page == 'projects.php' ? 'active' : ''; ?>">
                        <i class="fas fa-briefcase"></i> Проекты
                    </a></li>
                    <li><a href="contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">
                        <i class="fas fa-envelope"></i> Контакты
                    </a></li>
                </ul>
                
                <div class="theme-toggle">
                    <i class="fas fa-moon"></i>
                </div>
                
                <div class="hamburger">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </nav>
        </div>
    </header>