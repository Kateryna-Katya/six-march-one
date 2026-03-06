/**
 * Project: <?= $domainTitle ?>
 * Theme: AI for everyone
 * Version: 1.0.0
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. ИНИЦИАЛИЗАЦИЯ БИБЛИОТЕК ---
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    }

    // --- 2. THREE.JS: ФОНОВАЯ АНИМАЦИЯ HERO ---
    const initHeroParticles = () => {
        const container = document.getElementById('hero-canvas-container');
        if (!container || typeof THREE === 'undefined') return;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
        
        renderer.setSize(window.innerWidth, window.innerHeight);
        container.appendChild(renderer.domElement);

        // Создание облака точек (нейросеть/частицы)
        const geometry = new THREE.BufferGeometry();
        const vertices = [];
        for (let i = 0; i < 1500; i++) {
            vertices.push(
                Math.random() * 2000 - 1000,
                Math.random() * 2000 - 1000,
                Math.random() * 2000 - 1000
            );
        }
        geometry.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));

        const material = new THREE.PointsMaterial({
            color: 0xd4c7b0, // var(--color-accent)
            size: 2,
            transparent: true,
            opacity: 0.6
        });

        const points = new THREE.Points(geometry, material);
        scene.add(points);

        camera.position.z = 500;

        let mouseX = 0;
        let mouseY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX - window.innerWidth / 2) / 100;
            mouseY = (e.clientY - window.innerHeight / 2) / 100;
        });

        function animate() {
            requestAnimationFrame(animate);
            points.rotation.x += 0.0005;
            points.rotation.y += 0.0005;
            // Плавное следование за камерой
            camera.position.x += (mouseX - camera.position.x) * 0.05;
            camera.position.y += (-mouseY - camera.position.y) * 0.05;
            camera.lookAt(scene.position);
            renderer.render(scene, camera);
        }
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    };

    // --- 3. МОБИЛЬНОЕ МЕНЮ (БУРГЕР) ---
    const initMobileMenu = () => {
        const burger = document.querySelector('.burger');
        const mobileMenu = document.querySelector('#mobileMenu');
        const menuLinks = document.querySelectorAll('.mobile-menu__list a');

        if (!burger || !mobileMenu) return;

        const toggleMenu = () => {
            burger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        };

        burger.addEventListener('click', toggleMenu);
        menuLinks.forEach(link => link.addEventListener('click', toggleMenu));
    };

    // --- 4. ПЛАВНЫЙ СКРОЛЛ И ХЕДЕР ---
    const initScrollEffects = () => {
        const header = document.querySelector('#header');
        
        // Изменение прозрачности хедера
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.style.padding = '12px 0';
                header.style.background = 'rgba(249, 248, 246, 0.95)';
                header.style.boxShadow = '0 10px 30px rgba(0,0,0,0.05)';
            } else {
                header.style.padding = '20px 0';
                header.style.background = 'rgba(249, 248, 246, 0.8)';
                header.style.boxShadow = 'none';
            }
        });

        // Скролл по якорям
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    };

    // --- 5. ТАБЫ (СЕКЦИЯ КЕЙСЫ) ---
    const initTabs = () => {
        const tabButtons = document.querySelectorAll('.tabs__btn');
        const tabPanes = document.querySelectorAll('.tab-pane');

        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-tab');
                tabButtons.forEach(b => b.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById(targetId).classList.add('active');
                if (typeof AOS !== 'undefined') AOS.refresh();
            });
        });
    };

    // --- 6. АККОРДЕОН (СЕКЦИЯ FAQ) ---
    const initFaq = () => {
        const faqItems = document.querySelectorAll('.faq__item');
        faqItems.forEach(item => {
            const question = item.querySelector('.faq__question');
            question.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                faqItems.forEach(i => i.classList.remove('active'));
                if (!isActive) item.classList.add('active');
            });
        });
    };

    // --- 7. ФОРМА КОНТАКТОВ И КАПЧА ---
    const initContactForm = () => {
        const mainForm = document.getElementById('mainForm');
        const phoneInput = document.getElementById('phoneInput');
        const captchaLabel = document.getElementById('captchaLabel');
        const successMsg = document.getElementById('formSuccess');

        if (!mainForm) return;

        // Генерация капчи
        const n1 = Math.floor(Math.random() * 10) + 1;
        const n2 = Math.floor(Math.random() * 10) + 1;
        const correctResult = n1 + n2;
        if (captchaLabel) captchaLabel.innerText = `Решите пример: ${n1} + ${n2} = ?`;

        // Валидация телефона (только цифры)
        phoneInput?.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^\d+]/g, '');
        });

        // Сабмит формы
        mainForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const userCaptcha = document.getElementById('captchaInput').value;

            if (parseInt(userCaptcha) !== correctResult) {
                alert('Пожалуйста, решите пример правильно.');
                return;
            }

            const btn = mainForm.querySelector('button');
            const originalText = btn.innerText;
            btn.innerText = 'Отправка...';
            btn.disabled = true;

            // Имитация AJAX
            setTimeout(() => {
                successMsg.classList.add('active');
                mainForm.reset();
                btn.innerText = originalText;
                btn.disabled = false;
            }, 1500);
        });
    };

    // --- 8. COOKIE POPUP ---
    const initCookie = () => {
        const popup = document.getElementById('cookiePopup');
        const acceptBtn = document.getElementById('cookieAccept');

        if (!localStorage.getItem('cookiesAccepted')) {
            setTimeout(() => {
                popup.classList.add('active');
            }, 3000);
        }

        acceptBtn?.addEventListener('click', () => {
            localStorage.setItem('cookiesAccepted', 'true');
            popup.classList.remove('active');
        });
    };

    // --- 9. АНИМАЦИЯ ЛОГОТИПА (ANIME.JS) ---
    const initLogoAnim = () => {
        if (typeof anime !== 'undefined') {
            anime({
                targets: '.logo__dot',
                rotate: '225deg',
                duration: 2500,
                loop: true,
                direction: 'alternate',
                easing: 'easeInOutQuad'
            });
        }
    };

    // ЗАПУСК ВСЕХ МОДУЛЕЙ
    initHeroParticles();
    initMobileMenu();
    initScrollEffects();
    initTabs();
    initFaq();
    initContactForm();
    initCookie();
    initLogoAnim();
});