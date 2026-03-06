<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — Практический ИИ для каждого
    </title>

<link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect x='10' y='10' width='12' height='12' rx='2' transform='rotate(45 16 16)' fill='%233D342F'/><circle cx='16' cy='6' r='3' fill='%23D4C7B0'/><circle cx='16' cy='26' r='3' fill='%23A8A096'/><path d='M16 9V13' stroke='%233D342F' stroke-width='2' stroke-linecap='round'/><path d='M16 19V23' stroke='%233D342F' stroke-width='2' stroke-linecap='round'/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Montserrat:wght@700;800&display=swap"
        rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header" id="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <span class="logo__text">
                    <?= $domainTitle ?>
                </span>
            </a>

            <nav class="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#solutions" class="nav__link">Решения</a></li>
                    <li><a href="./#cases" class="nav__link">Кейсы</a></li>
                    <li><a href="./#about" class="nav__link">О проекте</a></li>
                    <li><a href="./#faq" class="nav__link">Вопросы</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--outline header__btn">Связаться</a>

            <button class="burger" aria-label="Меню">
                <span></span>
            </button>
        </div>
    </header>
<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-down">Политика касаемо обработки персональных данных</h1>

            <h2>1. Общие положения</h2>
            <p>
                Настоящая политика обработки персональных данных (далее —
                «Политика») определяет порядок и условия обработки персональных
                данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                устанавливает меры по обеспечению безопасности этих данных в соответствии с требованиями 
                <strong>General Data Protection Regulation (GDPR)</strong>.
            </p>
            <p>
                1.1. Важнейшей целью и условием осуществления своей деятельности
                Оператор считает соблюдение прав и свобод человека и гражданина при
                обработке его персональных данных, в том числе защиты прав на
                неприкосновенность частной жизни, личную и семейную тайну.
            </p>
            <p>
                1.2. Настоящая Политика применяется ко всей информации, которую
                Оператор может получить о посетителях (далее — «Пользователи»)
                веб-сайта <strong><?= $fullDomain ?></strong>.
            </p>

            <h2>2. Основные понятия, используемые в Политике</h2>
            <ul>
                <li>
                    <strong>Веб-сайт</strong> — совокупность графических и
                    информационных материалов, а также программных решений,
                    обеспечивающих их доступность в сети интернет по сетевому адресу
                    <strong><?= $fullDomain ?></strong>.
                </li>
                <li><strong>Пользователь</strong> — любой посетитель веб-сайта.</li>
                <li>
                    <strong>Персональные данные</strong> — любая информация,
                    относящаяся прямо или косвенно к определенному или определяемому
                    Пользователю веб-сайта.
                </li>
                <li>
                    <strong>Обработка персональных данных</strong> — любое действие
                    (операция) или совокупность действий, совершаемых с
                    использованием средств автоматизации или без них с персональными данными.
                </li>
                <li>
                    <strong>Безопасность персональных данных</strong> — защищенность
                    персональных данных от неправомерного или случайного доступа к
                    ним, уничтожения, изменения или блокирования.
                </li>
            </ul>

            <h2>3. Данные, которые мы обрабатываем</h2>
            <p>Оператор может обрабатывать следующие категории данных:</p>
            <ul>
                <li>
                    <strong>Персональные данные, предоставляемые Пользователем:</strong>
                    <ul>
                        <li>Имя (для персонализации общения);</li>
                        <li>Адрес электронной почты (Email);</li>
                        <li>Номера телефонов (валидация по стандартам <strong>Италии и ЕС</strong>).</li>
                    </ul>
                </li>
                <li>
                    <strong>Данные, собираемые автоматически:</strong>
                    <ul>
                        <li>
                            Также на сайте происходит сбор и обработка обезличенных данных
                            о посетителях (в т.ч. файлов «cookie») с помощью сервисов
                            интернет-статистики (Google Analytics и других). Эти данные включают 
                            IP-адрес, тип браузера и данные об использовании ИИ-инструментов платформы.
                        </li>
                    </ul>
                </li>
            </ul>
            <p>
                Вышеперечисленные данные далее по тексту Политики <strong><?= $domainTitle ?></strong> объединены общим
                понятием Персональные данные.
            </p>

            <h2>4. Цели обработки персональных данных</h2>
            <ul>
                <li>
                    Идентификация Пользователя для предоставления доступа к практическим 
                    материалам платформы <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Установление с Пользователем обратной связи, включая направление
                    уведомлений и запросов, касающихся использования AI-инструментов.
                </li>
                <li>
                    Заключение и исполнение соглашений на предоставление экспертных услуг в Европе.
                </li>
                <li>
                    Информирование Пользователя посредством отправки электронных писем. 
                    Пользователь всегда может отказаться от рассылок, направив
                    Оператору письмо на адрес
                    <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                    с пометкой «Отказ от уведомлений».
                </li>
            </ul>

            <h2>5. Правовые основания и безопасность</h2>
            <p>
                Оператор обрабатывает персональные данные Пользователя только при наличии добровольного согласия, 
                выраженного путем заполнения форм на сайте <strong><?= $domainTitle ?></strong>. 
                Мы принимаем необходимые технические меры для защиты данных в соответствии с европейскими стандартами кибербезопасности.
            </p>

            <h2>6. Заключительные положения</h2>
            <ul>
                <li>
                    Срок обработки персональных данных является неограниченным, либо до момента отзыва согласия Пользователем.
                </li>
                <li>
                    Пользователь может получить разъяснения по любым вопросам, обратившись к 
                    Оператору по электронной почте 
                    <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>.
                </li>
                <li>
                    Актуальная версия Политики находится в свободном 
                    доступе на сайте <strong><?= $fullDomain ?></strong>.
                </li>
            </ul>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(168, 160, 150, 0.2);">
                <p style="font-size: 0.9rem; opacity: 0.7;">Редакция от: Март 2026. Локация: Milano, Italy.</p>
            </div>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <a href="./#hero" class="logo footer__logo">
                    <span class="logo__dot"></span>
                    <span class="logo__text">
                        <?= $domainTitle ?>
                    </span>
                </a>
                <p class="footer__description">
                    Технологии, которые работают на вас. Пошаговый путь внедрения ИИ в повседневную жизнь и бизнес.
                </p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Навигация</h4>
                <ul class="footer__links">
                    <li><a href="./#hero">Главная</a></li>
                    <li><a href="./#solutions">Решения</a></li>
                    <li><a href="./#cases">Кейсы</a></li>
                    <li><a href="./#about">О проекте</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Юридическая информация</h4>
                <ul class="footer__links">
            <li><a href="./privacy.php">Privacy Policy</a></li>
            <li><a href="./cookies.php">Cookies Policy</a></li>
            <li><a href="./terms.php">Terms & Conditions</a></li>
            <li><a href="./return.php">Return Policy</a></li>
            <li><a href="./disclaimer.php">Disclaimer</a></li>
            <li><a href="./contact.php">Contact</a></li>
            <li><a href="./personal-data-policy.php">Personal Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <ul class="footer__contact-info">
                    <li>
                        <a href="tel:+390281278709">+39 02 8127 8709</a>
                    </li>
                    <li>
                        <a href="mailto:hello@<?= $fullDomain ?>">hello@
                            <?= $fullDomain ?>
                        </a>
                    </li>
                    <li>
                        <span>Via Dante, 17, 20121 Milano MI, Italy</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container footer__bottom">
            <p>&copy; 2026
                <?= $domainTitle ?>. Все права защищены. Предложение активно в странах ЕС.
            </p>
        </div>
    </footer>
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu__content">
        <ul class="mobile-menu__list">
            <li><a href="./#hero">Главная</a></li>
            <li><a href="./#solutions">Решения</a></li>
            <li><a href="./#cases">Кейсы</a></li>
            <li><a href="./#about">О проекте</a></li>
            <li><a href="./#faq">Вопросы</a></li>
            <li><a href="./#contact" class="btn btn--primary">Связаться</a></li>
        </ul>
    </div>
</div>

<div class="cookie-popup" id="cookiePopup">
    <div class="cookie-popup__content">
        <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie
                политике</a>.</p>
        <button class="btn btn--accent btn--sm" id="cookieAccept">Принять</button>
    </div>
</div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="script.js"></script>
</body>

</html>