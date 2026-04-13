<?php 
$page_title = 'Проекты | Моё Портфолио';
include 'header.php'; 
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Мои проекты</h1>
            <p class="page-subtitle">Последние работы, которые я реализовал</p>
        </div>
    </section>

    <section class="projects-section">
        <div class="container">
            <div class="projects-filter">
                <button class="filter-btn active" data-filter="all">Все</button>
                <button class="filter-btn" data-filter="web">Веб-сайты</button>
                <button class="filter-btn" data-filter="app">Приложения</button>
                <button class="filter-btn" data-filter="design">Дизайн</button>
            </div>

            <div class="projects-grid">
                <?php
                $projects = [
                    [
                        'category' => 'web',
                        'title' => 'Корпоративный портал',
                        'description' => 'Система для управления внутренними процессами компании',
                        'tech' => ['React', 'Node.js', 'MongoDB'],
                        'image' => 'project1'
                    ],
                    [
                        'category' => 'app',
                        'title' => 'Мобильное приложение',
                        'description' => 'Приложение для доставки еды с онлайн-оплатой',
                        'tech' => ['React Native', 'Firebase'],
                        'image' => 'project2'
                    ],
                    [
                        'category' => 'design',
                        'title' => 'UI/Дизайн системы',
                        'description' => 'Дизайн-система для финансового приложения',
                        'tech' => ['Figma', 'Adobe XD'],
                        'image' => 'project3'
                    ],
                    [
                        'category' => 'web',
                        'title' => 'Интернет-магазин',
                        'description' => 'Полнофункциональный магазин с админ-панелью',
                        'tech' => ['Laravel', 'Vue.js', 'MySQL'],
                        'image' => 'project4'
                    ]
                ];

                foreach ($projects as $project) {
                    echo '
                    <div class="project-card" data-category="' . $project['category'] . '">
                        <div class="project-image">
                            <div class="image-placeholder">
                                <div class="project-tech">' . implode(', ', $project['tech']) . '</div>
                            </div>
                        </div>
                        <div class="project-info">
                            <h3>' . $project['title'] . '</h3>
                            <p>' . $project['description'] . '</p>
                            <div class="project-tags">';
                    
                    foreach ($project['tech'] as $tech) {
                        echo '<span class="tech-tag">' . $tech . '</span>';
                    }
                    
                    echo '
                            </div>
                            <a href="#" class="project-link">Подробнее <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>