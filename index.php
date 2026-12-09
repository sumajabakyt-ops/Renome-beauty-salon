
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RENOMÉ — Beauty Salon</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">RENOMÉ<span>.</span></a>

    <nav class="navigation">
        <a href="index.php" data-kk="Басты бет" data-ru="Главная">Басты бет</a>
        <a href="services.php" data-kk="Қызметтер" data-ru="Услуги">Қызметтер</a>
        <a href="specialists.php" data-kk="Мамандар" data-ru="Мастера">Мамандар</a>
        <a href="gallery.php" data-kk="Галерея" data-ru="Галерея">Галерея</a>
        <a href="contact.php" data-kk="Байланыс" data-ru="Контакты">Байланыс</a>
    </nav>

    <div class="header-right">
        <select id="language">
            <option value="kk">KZ</option>
            <option value="ru">RU</option>
        </select>
        <a href="booking.php" class="header-btn"
           data-kk="Жазылу" data-ru="Записаться">Жазылу</a>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <p class="subtitle">BEAUTY • CARE • ELEGANCE</p>

        <h1 data-kk="Сұлулық — сенің табиғи ерекшелігің"
            data-ru="Красота — твоя естественная особенность">
            Сұлулық — сенің табиғи ерекшелігің
        </h1>

        <p class="hero-description"
           data-kk="Өзіңізге күтім жасаудың ерекше атмосферасын сезініңіз. RENOMÉ — сұлулық пен үйлесімділік мекені."
           data-ru="Почувствуйте особую атмосферу заботы о себе. RENOMÉ — пространство красоты и гармонии.">
           Өзіңізге күтім жасаудың ерекше атмосферасын сезініңіз.
           RENOMÉ — сұлулық пен үйлесімділік мекені.
        </p>

        <a href="booking.php" class="main-btn"
           data-kk="ОНЛАЙН ЖАЗЫЛУ →"
           data-ru="ОНЛАЙН ЗАПИСЬ →">
           ОНЛАЙН ЖАЗЫЛУ →
        </a>
    </div>

    <div class="hero-image">
        <img src="assets/images/salon.jpg" alt="RENOMÉ Beauty Salon">
    </div>
</section>

<section class="about">
    <p class="subtitle">WELCOME TO RENOMÉ</p>
    <h2 data-kk="Өзіңізге арналған ерекше кеңістік"
        data-ru="Особенное пространство для вас">
        Өзіңізге арналған ерекше кеңістік
    </h2>

    <p data-kk="Біз сізге кәсіби күтім, сапалы қызмет және жайлы атмосфера ұсынамыз."
       data-ru="Мы предлагаем профессиональный уход, качественный сервис и уютную атмосферу.">
       Біз сізге кәсіби күтім, сапалы қызмет және жайлы атмосфера ұсынамыз.
    </p>
</section>

<section class="categories">
    <div class="category-card">
        <h3>NAIL SERVICE</h3>
        <p data-kk="Маникюр және педикюр"
           data-ru="Маникюр и педикюр">Маникюр және педикюр</p>
    </div>

    <div class="category-card">
        <h3>HAIR SERVICE</h3>
        <p data-kk="Шаш күтімі және сәндеу"
           data-ru="Уход и укладка волос">Шаш күтімі және сәндеу</p>
    </div>

    <div class="category-card">
        <h3>MAKEUP</h3>
        <p data-kk="Макияж және қас күтімі"
           data-ru="Макияж и уход за бровями">Макияж және қас күтімі</p>
    </div>

    <div class="category-card">
        <h3>SPA & BODY</h3>
        <p data-kk="SPA және дене күтімі"
           data-ru="SPA и уход за телом">SPA және дене күтімі</p>
    </div>
</section>

<footer class="footer">
    <h2>RENOMÉ</h2>
    <p>Алматы, Назарбаев даңғылы, 152</p>
    <p>+7 701 099 0330</p>
    <p>© 2026 RENOMÉ Beauty Salon</p>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
