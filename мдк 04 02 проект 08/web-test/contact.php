<?php 
$page_title = 'Контакты | Моё Портфолио';
include 'header.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    $success = true;
}
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Контакты</h1>
            <p class="page-subtitle">Свяжитесь со мной для обсуждения вашего проекта</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-form-container">
                    <h2>Отправить сообщение</h2>
                    
                    <?php if (isset($success) && $success): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <p>Спасибо, <?php echo $name; ?>! Ваше сообщение отправлено. Я свяжусь с вами в ближайшее время.</p>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="contact-form">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Ваше имя" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" placeholder="Тема">
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Сообщение" rows="6" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Отправить сообщение
                        </button>
                    </form>
                </div>
                
                <div class="contact-info-container">
                    <h2>Контактная информация</h2>
                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Адрес</h3>
                                <p>Москва, Россия</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Телефон</h3>
                                <p>+7 (999) 123-45-67</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Email</h3>
                                <p>hello@portfolio.ru</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-details">
                                <h3>Часы работы</h3>
                                <p>Пн-Пт: 9:00 - 18:00</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="social-contact">
                        <h3>Социальные сети</h3>
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-codepen"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>