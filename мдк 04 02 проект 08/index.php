<?php
// Включение отображения ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Запускаем сессию
session_start();

// Определяем базовый URL
$base_url = 'http://' . $_SERVER['HTTP_HOST'] . '/venik-lox/';

// Проверяем авторизацию
$is_logged_in = isset($_SESSION['user_id']);

// Если не авторизован - показываем главную страницу
if (!$is_logged_in) {
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Личное портфолио - Вход</title>
        <link rel="stylesheet" href="<?php echo $base_url; ?>styles.css">
        <style>
            /* Дополнительные стили для главной страницы */
            .hero-section {
                text-align: center;
                padding: 80px 20px;
                color: white;
                background: linear-gradient(135deg, rgba(106, 17, 203, 0.9), rgba(37, 117, 252, 0.9));
                border-radius: 15px;
                margin-bottom: 40px;
            }
            
            .hero-title {
                font-size: 3.5rem;
                margin-bottom: 20px;
                font-weight: 700;
            }
            
            .hero-subtitle {
                font-size: 1.5rem;
                opacity: 0.9;
                margin-bottom: 30px;
            }
            
            .cta-buttons {
                display: flex;
                gap: 20px;
                justify-content: center;
                margin-top: 40px;
                flex-wrap: wrap;
            }
            
            .btn-hero {
                padding: 15px 40px;
                font-size: 18px;
                border-radius: 50px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            
            .btn-primary-hero {
                background: white;
                color: #6a11cb;
            }
            
            .btn-secondary-hero {
                background: transparent;
                color: white;
                border: 2px solid white;
            }
            
            .btn-hero:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            }
            
            .features {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 30px;
                margin: 60px 0;
            }
            
            .feature-card {
                background: white;
                padding: 30px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease;
            }
            
            .feature-card:hover {
                transform: translateY(-10px);
            }
            
            .feature-icon {
                font-size: 3rem;
                margin-bottom: 20px;
                color: #6a11cb;
            }
            
            .feature-title {
                font-size: 1.5rem;
                margin-bottom: 15px;
                color: #333;
            }
            
            .about-project {
                background: white;
                padding: 50px;
                border-radius: 15px;
                margin-top: 60px;
            }
            
            footer {
                text-align: center;
                margin-top: 60px;
                padding: 30px;
                color: white;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            @media (max-width: 768px) {
                .hero-title {
                    font-size: 2.5rem;
                }
                
                .hero-subtitle {
                    font-size: 1.2rem;
                }
                
                .cta-buttons {
                    flex-direction: column;
                    align-items: center;
                }
                
                .btn-hero {
                    width: 100%;
                    max-width: 300px;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <!-- Главный экран -->
            <div class="hero-section">
                <h1 class="hero-title">Личное портфолио</h1>
                <p class="hero-subtitle">Создайте свое профессиональное портфолио с безопасной системой аутентификации</p>
                
                <div class="cta-buttons">
                    <a href="register.php" class="btn-hero btn-primary-hero">Начать бесплатно</a>
                    <a href="login.php" class="btn-hero btn-secondary-hero">Войти в аккаунт</a>
                </div>
            </div>
            
            <!-- Особенности -->
            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h3 class="feature-title">Безопасная аутентификация</h3>
                    <p>Вход по номеру телефона с защитой паролем и секретными вопросами</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">💼</div>
                    <h3 class="feature-title">Профессиональное портфолио</h3>
                    <p>Создайте стильное портфолио для демонстрации своих навыков и проектов</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">🔄</div>
                    <h3 class="feature-title">Восстановление доступа</h3>
                    <p>Надежная система восстановления пароля через секретные вопросы</p>
                </div>
            </div>
            
            <!-- О проекте -->
            <div class="about-project">
                <h2>О проекте</h2>
                <p>Этот проект демонстрирует полнофункциональную систему аутентификации по номеру телефона с созданием личного портфолио пользователя. Разработан с использованием современных технологий веб-разработки.</p>
                
                <h3 style="margin-top: 30px;">Используемые технологии:</h3>
                <ul style="list-style: none; padding: 0; margin: 20px 0;">
                    <li>✅ PHP 8.0+ для серверной логики</li>
                    <li>✅ SQLite для хранения данных</li>
                    <li>✅ Современный CSS3 для стилизации</li>
                    <li>✅ Адаптивный дизайн для всех устройств</li>
                    <li>✅ Защита от CSRF атак</li>
                    <li>✅ Хэширование паролей</li>
                </ul>
            </div>
            
            <!-- Футер -->
            <footer>
                <p>© <?php echo date('Y'); ?> Личное портфолио. Все права защищены.</p>
                <p style="margin-top: 10px; opacity: 0.8;">
                    <a href="init-db.php" style="color: white; text-decoration: underline;">Инициализировать базу данных</a>
                </p>
            </footer>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// ============================================
// ЕСЛИ ПОЛЬЗОВАТЕЛЬ АВТОРИЗОВАН
// ============================================

// Подключаем конфигурацию БД
require_once 'config.php';

// Инициализируем БД
initDatabase();

// Проверяем авторизацию
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = 'Для доступа требуется авторизация';
        header('Location: login.php');
        exit();
    }
}
checkAuth();

// Получаем данные пользователя
$db = getDB();
$stmt = $db->prepare("SELECT phone, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мое портфолио</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>styles.css">
    <style>
        /* Стили для личного кабинета */
        .portfolio-header {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .user-menu {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            z-index: 1000;
        }
        
        .user-phone {
            font-weight: bold;
            color: #333;
            font-size: 16px;
        }
        
        .logout-btn-small {
            background: #ff4757;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.3s ease;
        }
        
        .logout-btn-small:hover {
            background: #ff3742;
            text-decoration: none;
        }
        
        .welcome-title {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 10px;
        }
        
        .welcome-subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        .user-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
        }
        
        /* Секции портфолио */
        .portfolio-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .section-title {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 25px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border-radius: 4px;
        }
        
        /* Карточки навыков */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .skill-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            border-left: 4px solid #6a11cb;
            transition: transform 0.3s ease;
        }
        
        .skill-card:hover {
            transform: translateY(-5px);
            background: #f0f2f5;
        }
        
        .skill-title {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .skill-list {
            list-style: none;
            padding: 0;
        }
        
        .skill-list li {
            padding: 8px 0;
            color: #555;
            border-bottom: 1px solid #eee;
        }
        
        .skill-list li:last-child {
            border-bottom: none;
        }
        
        /* Карточки проектов */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        
        .project-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
        }
        
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-color: #6a11cb;
        }
        
        .project-title {
            font-size: 1.4rem;
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .project-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        
        .tech-tag {
            padding: 5px 12px;
            background: #e9ecef;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: #495057;
        }
        
        .tech-tag.php {
            background: #f0e6ff;
            color: #6a11cb;
        }
        
        .tech-tag.sqlite {
            background: #e6f7ff;
            color: #1890ff;
        }
        
        .tech-tag.css {
            background: #fff7e6;
            color: #fa8c16;
        }
        
        /* Контактная информация */
        .contacts-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .contacts-list li {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .contacts-list li:last-child {
            border-bottom: none;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }
        
        .contact-info h4 {
            margin: 0 0 5px 0;
            color: #333;
            font-size: 16px;
        }
        
        .contact-info p {
            margin: 0;
            color: #666;
        }
        
        /* Футер портфолио */
        .portfolio-footer {
            text-align: center;
            margin-top: 60px;
            padding: 30px;
            color: #666;
            border-top: 1px solid #f0f0f0;
            background: white;
            border-radius: 15px;
        }
        
        /* Адаптивность */
        @media (max-width: 768px) {
            .user-menu {
                position: static;
                margin-bottom: 20px;
                justify-content: center;
            }
            
            .welcome-title {
                font-size: 2rem;
            }
            
            .portfolio-header {
                padding: 30px 20px;
            }
            
            .skills-grid,
            .projects-grid {
                grid-template-columns: 1fr;
            }
            
            .portfolio-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Меню пользователя -->
    <div class="user-menu">
        <span class="user-phone"><?php echo htmlspecialchars($user['phone']); ?></span>
        <a href="logout.php" class="logout-btn-small">Выйти</a>
    </div>
    
    <div class="container">
        <!-- Заголовок портфолио -->
        <div class="portfolio-header">
            <div class="user-avatar">
                <?php echo strtoupper(substr($user['phone'], -2)); ?>
            </div>
            <h1 class="welcome-title">Добро пожаловать, <?php echo htmlspecialchars($user['phone']); ?>!</h1>
            <p class="welcome-subtitle">Ваше личное портфолио разработчика</p>
            <p style="color: #888; margin-top: 10px;">
                Зарегистрирован: <?php echo date('d.m.Y', strtotime($user['created_at'])); ?>
            </p>
        </div>
        
        <!-- Сообщения об ошибках/успехе -->
        <?php
        if (isset($_SESSION['error'])) {
            echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        ?>
        
        <!-- Раздел "Обо мне" -->
        <div class="portfolio-section">
            <h2 class="section-title">👤 Обо мне</h2>
            <div style="display: flex; gap: 30px; align-items: center;">
                <div style="flex: 1;">
                    <h3 style="color: #333; margin-bottom: 15px;">Веб-разработчик</h3>
                    <p style="line-height: 1.6; color: #555; margin-bottom: 20px;">
                        Привет! Я backend-разработчик с фокусом на создании безопасных и масштабируемых веб-приложений. 
                        Имею опыт работы с современным стеком технологий и интересуюсь всеми аспектами веб-разработки.
                    </p>
                    <p style="line-height: 1.6; color: #555;">
                        В этом проекте я реализовал полную систему аутентификации с защитой от распространенных уязвимостей,
                        используя современные практики безопасности и разработки.
                    </p>
                </div>
                <div style="flex: 1;">
                    <div style="background: #f8f9fa; padding: 25px; border-radius: 10px;">
                        <h4 style="color: #333; margin-bottom: 15px;">📊 Статистика профиля</h4>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                <strong>ID пользователя:</strong> #<?php echo $_SESSION['user_id']; ?>
                            </li>
                            <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                <strong>Телефон:</strong> <?php echo htmlspecialchars($user['phone']); ?>
                            </li>
                            <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
                                <strong>Дата регистрации:</strong> <?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?>
                            </li>
                            <li style="padding: 8px 0;">
                                <strong>Статус:</strong> <span style="color: #52c41a;">● Активен</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Раздел "Навыки" -->
        <div class="portfolio-section">
            <h2 class="section-title">💼 Технические навыки</h2>
            <div class="skills-grid">
                <div class="skill-card">
                    <h3 class="skill-title">Backend разработка</h3>
                    <ul class="skill-list">
                        <li>PHP 7/8 (OOP, MVC, Design Patterns)</li>
                        <li>Базы данных: MySQL, PostgreSQL, SQLite</li>
                        <li>REST API разработка</li>
                        <li>Фреймворки: Laravel, Symfony</li>
                        <li>Кэширование: Redis, Memcached</li>
                    </ul>
                </div>
                
                <div class="skill-card">
                    <h3 class="skill-title">Frontend разработка</h3>
                    <ul class="skill-list">
                        <li>HTML5, CSS3, SASS/LESS</li>
                        <li>JavaScript (ES6+), TypeScript</li>
                        <li>Vue.js, React (базовые знания)</li>
                        <li>Адаптивная и кроссбраузерная верстка</li>
                        <li>Webpack, Vite</li>
                    </ul>
                </div>
                
                <div class="skill-card">
                    <h3 class="skill-title">DevOps & Инструменты</h3>
                    <ul class="skill-list">
                        <li>Git, GitHub, GitLab</li>
                        <li>Docker, Docker Compose</li>
                        <li>Linux/Unix, Bash scripting</li>
                        <li>Nginx/Apache настройка</li>
                        <li>CI/CD (GitHub Actions)</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Раздел "Проекты" -->
        <div class="portfolio-section">
            <h2 class="section-title">🚀 Мои проекты</h2>
            <div class="projects-grid">
                <div class="project-card">
                    <h3 class="project-title">Система аутентификации</h3>
                    <p class="project-description">
                        Полнофункциональная система регистрации и входа по номеру телефона с восстановлением пароля через секретные вопросы. 
                        Реализованы современные меры безопасности.
                    </p>
                    <div class="tech-tags">
                        <span class="tech-tag php">PHP</span>
                        <span class="tech-tag sqlite">SQLite</span>
                        <span class="tech-tag css">CSS3</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">Security</span>
                    </div>
                </div>
                
                <div class="project-card">
                    <h3 class="project-title">Корпоративный портал</h3>
                    <p class="project-description">
                        Внутренняя система для управления задачами, документами и коммуникацией сотрудников компании.
                        Включает модуль отчетности и уведомлений.
                    </p>
                    <div class="tech-tags">
                        <span class="tech-tag">Laravel</span>
                        <span class="tech-tag">MySQL</span>
                        <span class="tech-tag">Vue.js</span>
                        <span class="tech-tag">Redis</span>
                        <span class="tech-tag">Docker</span>
                    </div>
                </div>
                
                <div class="project-card">
                    <h3 class="project-title">E-commerce платформа</h3>
                    <p class="project-description">
                        Онлайн-магазин с системой управления товарами, корзиной покупок, оплатой и отслеживанием заказов.
                        Интеграция с платежными системами.
                    </p>
                    <div class="tech-tags">
                        <span class="tech-tag">Symfony</span>
                        <span class="tech-tag">PostgreSQL</span>
                        <span class="tech-tag">React</span>
                        <span class="tech-tag">Stripe API</span>
                        <span class="tech-tag">WebSockets</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Раздел "Контакты" -->
        <div class="portfolio-section">
            <h2 class="section-title">📞 Контакты</h2>
            <ul class="contacts-list">
                <li>
                    <div class="contact-icon">📱</div>
                    <div class="contact-info">
                        <h4>Телефон</h4>
                        <p><?php echo htmlspecialchars($user['phone']); ?></p>
                    </div>
                </li>
                <li>
                    <div class="contact-icon">📧</div>
                    <div class="contact-info">
                        <h4>Email</h4>
                        <p>developer<?php echo $_SESSION['user_id']; ?>@example.com</p>
                    </div>
                </li>
                <li>
                    <div class="contact-icon">🐙</div>
                    <div class="contact-info">
                        <h4>GitHub</h4>
                        <p>github.com/your-profile</p>
                    </div>
                </li>
                <li>
                    <div class="contact-icon">💼</div>
                    <div class="contact-info">
                        <h4>LinkedIn</h4>
                        <p>linkedin.com/in/your-profile</p>
                    </div>
                </li>
            </ul>
        </div>
        
        <!-- Футер -->
        <div class="portfolio-footer">
            <p>© <?php echo date('Y'); ?> Личное портфолио. Все права защищены.</p>
            <p style="margin-top: 10px; font-size: 14px; color: #888;">
                Последний вход: <?php echo date('d.m.Y H:i'); ?>
            </p>
        </div>
    </div>
</body>
</html>