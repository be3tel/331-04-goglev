<?php 
$page_title = 'Обо мне | Моё Портфолио';
include 'header.php'; 
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Обо мне</h1>
            <p class="page-subtitle">Узнайте больше о моём опыте и навыках</p>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-image">
                    <div class="image-container">
                        <div class="main-image">
                            <div class="avatar-placeholder">
                                <div class="avatar-initials">WD</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-content">
                    <h2>Привет, меня зовут Алексей</h2>
                    <p class="about-text">Я профессиональный веб-разработчик с более чем 5-летним опытом создания современных веб-приложений. Специализируюсь на разработке пользовательских интерфейсов и серверных решений.</p>
                    
                    <div class="about-stats">
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Завершенных проектов</div>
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
            </div>
        </div>
    </section>

    <section class="timeline-section">
        <div class="container">
            <h2 class="section-title">Мой опыт</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">2023 - настоящее время</div>
                    <div class="timeline-content">
                        <h3>Senior Frontend Developer</h3>
                        <p>Tech Solutions Inc.</p>
                        <p>Разработка сложных SPA-приложений на React, руководство командой разработки</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2021 - 2023</div>
                    <div class="timeline-content">
                        <h3>Fullstack Developer</h3>
                        <p>Digital Agency "Creative Mind"</p>
                        <p>Создание веб-приложений на Laravel и Vue.js, работа с REST API</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>