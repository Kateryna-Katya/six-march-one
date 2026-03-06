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
            <h1 data-aos="fade-down">Политика конфиденциальности</h1>

            <p>
                Настоящая Политика конфиденциальности распространяется на персональные данные,
                предоставляемые пользователями платформы <strong><?= $domainTitle ?></strong>, как для получения
                практических рекомендаций по использованию ИИ, так и для других взаимодействий в электронном
                формате, включая участие в экспертных программах, технических воркшопах и информационное сопровождение.
            </p>

            <p>
                <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения и дополнения
                в действующие положения Политики. Эти изменения будут иметь приоритет над текущими
                положениями. Обратите внимание, что наши ресурсы могут содержать ссылки на сторонние сервисы (например, библиотеки визуализации или AI-инструменты), которые имеют свои
                собственные регламенты. В таких случаях <strong><?= $domainTitle ?></strong> не несет ответственности за содержание и соблюдение
                конфиденциальности любой сторонней компании.
            </p>

            <h2>Порядок сбора, хранения и уничтожения данных</h2>
            <p>
                <strong><?= $domainTitle ?></strong> собирает персональные данные только с вашего добровольного согласия
                и исключительно для предоставления качественного контента: доступа к базе практик ИИ,
                участия в аналитических сессиях и внедрения инноваций. Для
                предотвращения утечки данных мы используем комплекс мер безопасности в соответствии со стандартами <strong>ЕС и Италии</strong>, включая современные протоколы шифрования.
            </p>

            <p>
                Максимальный срок хранения персональных данных составляет 75
                лет с даты получения информации, если иное не предусмотрено законодательством. В остальных случаях данные хранятся до
                момента официального отзыва согласия пользователем или завершения деятельности платформы.
            </p>

            <p>
                Уничтожение, обезличивание или блокирование данных осуществляется по достижении целей сбора или по официальному запросу клиента, направленному на нашу почту.
            </p>

            <p>
                <strong><?= $domainTitle ?></strong> собирает данные в следующих категориях:
            </p>

            <h2>Техническая информация:</h2>
            <ul>
                <li>время доступа и ваш IP-адрес;</li>
                <li>источники перехода на интернет-ресурс <strong><?= $fullDomain ?></strong>;</li>
                <li>страницы сайта, посещаемые пользователем;</li>
                <li>взаимодействие с интерактивными блоками (включая визуализации Three.js);</li>
                <li>информация, предоставляемая браузером (тип устройства, версия ОС);</li>
                <li>номер телефона (в случае инициации звонка по указанным контактам).</li>
            </ul>

            <p>
                При заполнении форм обратной связи мы собираем информацию, 
                необходимую для персонализации AI-решений:
            </p>
            <ul>
                <li>имя пользователя;</li>
                <li>e-mail и номер телефона для оперативной связи;</li>
            </ul>

            <h2>Информация о действиях пользователя:</h2>
            <ul>
                <li>сведения о запросах, отправленных через формы на сайте;</li>
                <li>данные о полученных консультациях и пройденных практических модулях;</li>
                <li>информация о соглашениях между клиентом и <strong><?= $domainTitle ?></strong>;</li>
                <li>сведения о произведенных транзакциях, предусмотренные действующим законодательством Италии и Евросоюза.</li>
            </ul>

            <h2>Цели обработки персональных данных:</h2>
            <ul>
                <li>предоставление доступа к базе практик и инструментов искусственного интеллекта;</li>
                <li>анализ предпочтений пользователей для улучшения интерфейса платформы;</li>
                <li>информирование о новых материалах, обновлениях и акциях через e-mail рассылки;</li>
                <li>обеспечение оперативной экспертной поддержки по вопросам ИИ.</li>
            </ul>

            <h2>
                <strong><?= $domainTitle ?></strong> не передает данные третьим лицам, за исключением:
            </h2>
            <ul>
                <li>получения прямого согласия пользователя;</li>
                <li>требования компетентных государственных органов <strong>Италии</strong> в строгом соответствии с законом;</li>
                <li>случаев реорганизации или слияния компании.</li>
            </ul>

            <h2>Использование файлов cookie и аналитики</h2>
            <p>
                Файлы cookie позволяют нам сохранять ваши предпочтения (например, <strong>настройки региона Италия</strong>) и анализировать трафик, 
                чтобы сделать работу с <strong><?= $fullDomain ?></strong> удобнее. Мы используем их для статистического анализа и повышения производительности. Вы можете в любой момент изменить настройки Cookies в своем браузере.
            </p>

            <h2>Права пользователя (GDPR)</h2>
            <p>
                Вы имеете право на доступ, исправление или полное удаление ваших данных в соответствии с регламентом <strong>GDPR</strong>. 
                По любым вопросам конфиденциальности, пожалуйста, свяжитесь с командой <strong><?= $domainTitle ?></strong>: 
                <br>
                Email: <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
            </p>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(168, 160, 150, 0.2);">
                <p style="font-size: 0.8rem; opacity: 0.6;">Последнее обновление: Март 2026. Локация: Milano, Italy.</p>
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