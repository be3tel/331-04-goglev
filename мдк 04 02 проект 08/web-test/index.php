<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Моё Портфолио | Веб-разработчик</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Навигация -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-container">
                <a href="index.php" class="logo">
                    <i class="fas fa-code logo-icon"></i>
                    <span>Portfolio<span class="logo-dot">.</span></span>
                </a>
                
                <ul class="nav-menu">
                    <li><a href="#home" class="nav-link active"><i class="fas fa-home"></i> Главная</a></li>
                    <li><a href="#about" class="nav-link"><i class="fas fa-user"></i> Обо мне</a></li>
                    <li><a href="#skills" class="nav-link"><i class="fas fa-tools"></i> Навыки</a></li>
                    <li><a href="#projects" class="nav-link"><i class="fas fa-briefcase"></i> Проекты</a></li>
                    <li><a href="#contact" class="nav-link"><i class="fas fa-envelope"></i> Контакты</a></li>
                </ul>
                
                <div class="theme-toggle">
                    <i class="fas fa-moon"></i>
                </div>
                
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Основное содержимое -->
    <main>
        <!-- Герой секция -->
        <section id="home" class="hero">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <h6 class="hero-subtitle">Привет, меня зовут</h6>
                        <h1 class="hero-title">Алексей <span class="highlight">Иванов</span></h1>
                        <h2 class="hero-role">Я <span class="typed-text"></span></h2>
                        <p class="hero-description">
                            Профессиональный веб-разработчик с 5+ годами опыта. 
                            Создаю современные, быстрые и адаптивные веб-приложения 
                            с использованием новейших технологий.
                        </p>
                        <div class="hero-buttons">
                            <a href="#projects" class="btn btn-primary">
                                <i class="fas fa-briefcase"></i> Мои работы
                            </a>
                            <a href="#contact" class="btn btn-secondary">
                                <i class="fas fa-envelope"></i> Связаться
                            </a>
                        </div>
                        
                        <div class="hero-stats">
                            <div class="stat-item">
                                <div class="stat-number">50+</div>
                                <div class="stat-label">Проектов</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">5+</div>
                                <div class="stat-label">Лет опыта</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">100%</div>
                                <div class="stat-label">Довольных клиентов</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hero-image">
                        <div class="image-wrapper">
                            <div class="avatar-placeholder">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="floating-icons">
                                <div class="icon html"><i class="fab fa-html5"></i></div>
                                <div class="icon css"><i class="fab fa-css3-alt"></i></div>
                                <div class="icon js"><i class="fab fa-js"></i></div>
                                <div class="icon php"><i class="fab fa-php"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Обо мне -->
        <section id="about" class="about">
            <div class="container">
                <div class="section-header">
                    <h6 class="section-subtitle">Познакомимся</h6>
                    <h2 class="section-title">Обо мне</h2>
                    <div class="divider"></div>
                </div>
                
                <div class="about-content">
                    <div class="about-image">
                        <div class="image-container">
                            <div class="main-image">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="about-text">
                        <h3>Веб-разработчик из Москвы</h3>
                        <p>
                            Я специализируюсь на создании современных веб-приложений с использованием 
                            PHP, JavaScript и современных фреймворков. Люблю превращать сложные задачи 
                            в простые и элегантные решения.
                        </p>
                        
                        <div class="about-info">
                            <div class="info-item">
                                <span class="info-label">Имя:</span>
                                <span class="info-value">Алексей Иванов</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value">hello@portfolio.ru</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Телефон:</span>
                                <span class="info-value">+7 (999) 123-45-67</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Город:</span>
                                <span class="info-value">Москва, Россия</span>
                            </div>
                        </div>
                        
                        <a href="#" class="btn btn-primary">
                            <i class="fas fa-download"></i> Скачать резюме
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Навыки -->
        <section id="skills" class="skills">
            <div class="container">
                <div class="section-header">
                    <h6 class="section-subtitle">Что я умею</h6>
                    <h2 class="section-title">Мои навыки</h2>
                    <div class="divider"></div>
                </div>
                
                <div class="skills-grid">
                    <div class="skill-category">
                        <h3><i class="fas fa-code"></i> Frontend</h3>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>HTML5</span>
                                <span>95%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>CSS3 / SCSS</span>
                                <span>90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>JavaScript</span>
                                <span>85%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>React</span>
                                <span>80%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="skill-category">
                        <h3><i class="fas fa-server"></i> Backend</h3>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>PHP</span>
                                <span>90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>Node.js</span>
                                <span>75%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>MySQL</span>
                                <span>85%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>Laravel</span>
                                <span>80%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="skill-category">
                        <h3><i class="fas fa-tools"></i> Инструменты</h3>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>Git</span>
                                <span>85%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>Figma</span>
                                <span>75%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 75%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>Docker</span>
                                <span>70%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 70%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span>Webpack</span>
                                <span>65%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Проекты -->
        <section id="projects" class="projects">
            <div class="container">
                <div class="section-header">
                    <h6 class="section-subtitle">Мои работы</h6>
                    <h2 class="section-title">Последние проекты</h2>
                    <div class="divider"></div>
                </div>
                
                <div class="projects-grid">
                    <div class="project-card">
                        <div class="project-image">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="project-content">
                            <h3>Интернет-магазин</h3>
                            <p>Полнофункциональный магазин с корзиной и оплатой</p>
                            <div class="project-tech">
                                <span>PHP</span>
                                <span>MySQL</span>
                                <span>JavaScript</span>
                            </div>
                            <a href="#" class="project-link">
                                <i class="fas fa-external-link-alt"></i> Посмотреть
                            </a>
                        </div>
                    </div>
                    
                    <div class="project-card">
                        <div class="project-image">
                            <i class="fas fa-blog"></i>
                        </div>
                        <div class="project-content">
                            <h3>Блог-платформа</h3>
                            <p>Система для публикации статей с админкой</p>
                            <div class="project-tech">
                                <span>Laravel</span>
                                <span>Vue.js</span>
                                <span>MySQL</span>
                            </div>
                            <a href="#" class="project-link">
                                <i class="fas fa-external-link-alt"></i> Посмотреть
                            </a>
                        </div>
                    </div>
                    
                    <div class="project-card">
                        <div class="project-image">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="project-content">
                            <h3>Мобильное приложение</h3>
                            <p>Приложение для заказа такси с геолокацией</p>
                            <div class="project-tech">
                                <span>React Native</span>
                                <span>Node.js</span>
                                <span>MongoDB</span>
                            </div>
                            <a href="#" class="project-link">
                                <i class="fas fa-external-link-alt"></i> Посмотреть
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Контакты -->
        <section id="contact" class="contact">
            <div class="container">
                <div class="section-header">
                    <h6 class="section-subtitle">Свяжитесь со мной</h6>
                    <h2 class="section-title">Контакты</h2>
                    <div class="divider"></div>
                </div>
                
                <div class="contact-content">
                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Адрес</h3>
                                <p>Москва, Россия</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Телефон</h3>
                                <p>+7 (999) 123-45-67</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Email</h3>
                                <p>hello@portfolio.ru</p>
                            </div>
                        </div>
                        
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-codepen"></i></a>
                        </div>
                    </div>
                    
                    <div class="contact-form">
                        <form id="contactForm">
                            <div class="form-group">
                                <input type="text" placeholder="Ваше имя" required>
                            </div>
                            <div class="form-group">
                                <input type="email" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <input type="text" placeholder="Тема" required>
                            </div>
                            <div class="form-group">
                                <textarea placeholder="Сообщение" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Отправить сообщение
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Подвал -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Моё Портфолио. Все права защищены.</p>
        </div>
    </footer>

    <!-- Скрипты -->
    <script src="js/script.js"></script>
    <script>
        // Анимация текста (простая версия)
        const typedTextSpan = document.querySelector('.typed-text');
        const textArray = ['Веб-разработчик', 'Frontend разработчик', 'Backend разработчик', 'Fullstack разработчик'];
        let textArrayIndex = 0;
        let charIndex = 0;
        
        function type() {
            if (charIndex < textArray[textArrayIndex].length) {
                typedTextSpan.textContent += textArray[textArrayIndex].charAt(charIndex);
                charIndex++;
                setTimeout(type, 100);
            } else {
                setTimeout(erase, 2000);
            }
        }
        
        function erase() {
            if (charIndex > 0) {
                typedTextSpan.textContent = textArray[textArrayIndex].substring(0, charIndex - 1);
                charIndex--;
                setTimeout(erase, 50);
            } else {
                textArrayIndex++;
                if (textArrayIndex >= textArray.length) textArrayIndex = 0;
                setTimeout(type, 500);
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            if (textArray.length) setTimeout(type, 1000);
        });
    </script>
</body>
</html>