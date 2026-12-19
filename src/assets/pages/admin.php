<?php
session_start();
// Якщо в сесії немає прапорця авторизації, перенаправляємо на сторінку входу
if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<!doctype html>
<html lang="uk">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Редагування інформації сайту (Сторінка Адміністратора)</title>
        <link rel="icon" type="image/png" sizes="16x16" href="/assets/img/favicon/favicon-16x16.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <link rel="stylesheet" href="/assets/css/style.css" />
    </head>
    <body>
        <div class="wrapper">
            <header class="header">
                    <div class="header__container">
                        <div class="header__logo-box">
                                <a href="/index.html" class="header__logo"><img alt="logo" class="header__logo-img" src="/assets/img/header_img/logo.png"></img><h1>Львівський музичний фаховий коледж <br> ім.С.П.Людкевича</h1>
                                </a>             
                                <button class="icon-menu" type="button">
                                <span></span></button>
                        </div>
                        <div class="header__nav nav">
                            <nav class="nav__body">
                                <ul class="nav__list">
                                    <li class="nav__item">
                                        <a href="/index.html" class="nav__link">Головна</a>
                                    </li>
                                    <li class="nav__item dropdown">
                                        <a href="#" class="nav__link dropdown__toggle">Про нас</a>
                                        <ul class="dropdown-menu">
                                            <li><a href="/internal-pages/about/history.html" class="nav__link dropdown-menu_link">Історія</a></li>
                                            <li><a href="/internal-pages/about/administration.html"class="nav__link dropdown-menu_link">Адміністрація</a></li>
                                            <li><a href="/internal-pages/about/departments.html" class="nav__link dropdown-menu_link">Відділи</a></li>
                                            <li><a href="/internal-pages/about/bands.html" class="nav__link dropdown-menu_link">Колективи</a></li>
                                            <li><a href="/internal-pages/about/news.html" class="nav__link dropdown-menu_link">Новини</a></li>
                                            <li><a href="/internal-pages/about/school.html" class="nav__link dropdown-menu_link">Школа педагогічної практики</a></li>
                                            <li><a href="/internal-pages/about/strategy.html" class="nav__link dropdown-menu_link">Стратегія розвитку</a></li>
                                            <li><a href="/internal-pages/about/work-places.html" class="nav__link dropdown-menu_link">Вакансії</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav__item dropdown">
                                        <a href="#" class="nav__link dropdown__toggle">Абітурієнтові</a>
                                        <ul class="dropdown-menu">
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=annonounce"class="nav__link dropdown-menu_link">Оголошення</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=rules"class="nav__link dropdown-menu_link">Правила прийому</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=polozhennya" class="nav__link dropdown-menu_link">Положення</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=submission"class="nav__link dropdown-menu_link">Порядок подання та розгляду заяв в електронній формі</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=requirements"class="nav__link dropdown-menu_link">Вимоги до вступу</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=schedule"class="nav__link dropdown-menu_link">Розклад консультацій та вступних випробувань</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=results" class="nav__link dropdown-menu_link">Результати вступних випробувань</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=rating" class="nav__link dropdown-menu_link">Рейтинг</a></li>
                                            <li><a href="/internal-pages/admission/admission-details.html?tab=orders" class="nav__link dropdown-menu_link">Накази про зарахування</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav__item dropdown">
                                        <a href="#" class="nav__link dropdown__toggle">Студенту</a>
                                        <ul class="dropdown-menu">
                                            <li><a href="/internal-pages/students/single-students.html?tab=schedule_classes" class="nav__link dropdown-menu_link">Розклад занять</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=schedule_exams"class="nav__link dropdown-menu_link">Розклад сесії</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=academic_rating" class="nav__link dropdown-menu_link">Рейтинг успішності</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=schedule_year" class="nav__link dropdown-menu_link">Графік освітнього процесу</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=student_government" class="nav__link dropdown-menu_link">Студентське самоврядування</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=student_rules" class="nav__link dropdown-menu_link">Правила поведінки здобувачів освіти</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=practical_education" class="nav__link dropdown-menu_link">Правила поведінки здобувачів освіти</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=choise_lessions" class="nav__link dropdown-menu_link">Каталог вибіркових дисциплін</a></li>
                                            <li><a href="/internal-pages/students/single-students.html?tab=lession_base" class="nav__link dropdown-menu_link">Комплекси навчально-методичного забезпечення</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav__item dropdown">
                                        <a href="#" class="nav__link dropdown__toggle">Якість освіти</a>
                                        <ul class="dropdown-menu">
                                            <li><a href="/internal-pages/quality/single-quality.html?tab=monitoring"class="nav__link dropdown-menu_link">Моніторинг якості освіти</a></li>
                                            <li><a href="/internal-pages/quality/single-quality.html?tab=survey" class="nav__link dropdown-menu_link">Анкетування</a></li>
                                            <li><a href="/internal-pages/quality/single-quality.html?tab=qualification" class="nav__link dropdown-menu_link">Акредитація</a></li>
                                            <li><a href="/internal-pages/quality/single-quality.html?tab=atestation" class="nav__link dropdown-menu_link">Атестація викладачів</a></li>
                                            <li><a href="/internal-pages/quality/single-quality.html?tab=integrity" class="nav__link dropdown-menu_link">Академічна доброчесність</a></li>
                                            <li><a href="/internal-pages/quality/single-quality.html?tab=stakeholders" class="nav__link dropdown-menu_link">Співпраця зі стейкхолдерами</a></li>
                                            <li><a href="/internal-pages/quality/single-quality.html?tab=educational_components" class="nav__link dropdown-menu_link">Перелік освітніх компонентів</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav__item dropdown">
                                        <a href="#" class="nav__link dropdown__toggle">Документи</a>
                                        <ul class="dropdown-menu">
                                            <li><a href="/internal-pages/documents/single-documents.html?category=statuts" class="nav__link dropdown-menu_link">Статут</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=polozhennya"class="nav__link dropdown-menu_link">Положення</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=orders" class="nav__link dropdown-menu_link">Накази</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=educational_professional_plans" class="nav__link dropdown-menu_link">Освітньо-професійні програми</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=license" class="nav__link dropdown-menu_link">Ліцензія та сертифікати</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=inside_rules" class="nav__link dropdown-menu_link">Колективний договір та правила внутрішнього трудового розпорядку </a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=diplom" class="nav__link dropdown-menu_link">Порядок видачі дублікату диплому</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=anti_corruption" class="nav__link dropdown-menu_link">Антикорупція</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=materialne" class="nav__link dropdown-menu_link">Матеріально-технічне забезпечення</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=financial" class="nav__link dropdown-menu_link">Фінансові документи</a></li>
                                            <li><a href="/internal-pages/documents/single-documents.html?category=reports" class="nav__link dropdown-menu_link">Звіти</a></li>
                                        </ul>
                                    </li>
                                    <li class="nav__item">
                                        <a href="#contacts" class="nav__link">Контакти</a>
                                    </li>                       
                                </ul>
                            </nav>
                        </div>
                    </div>
            </header>
            <main class="page">
                <div class="forms__container">
                    <!-- <div class="forms__nav">
                        <button class="tab-btn" data-target="administration-section">Адміністрація</button>
                        <button class="tab-btn" data-target="news-section">Новини</button>
                        <button class="tab-btn" data-target="news-section">Стратегія</button>
                        <button class="tab-btn" data-target="admission-section">Абітурієнтам</button>
                    </div> -->
                    <!-- Форма Головної сторінки і секції вступ -->
                    <div id="intro-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Строки вступної кампанії</h3>
                            <p class="forms-content__desc section-desc">
                                Редагування головного банера та ключових дат для абітурієнтів.
                            </p>
                        </div>
                        <form class="form" id="form-intro">
                            <input type="hidden" name="form_type" value="intro_page" />
                            <div class="form__group">
                                <label class="form__label" for="intro-title">Заголовок блоку:</label>
                                <input class="form__input" type="text" id="intro-title" name="title" required />
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="intro-documents">Прийом документів:</label>
                                <input class="form__input" type="text" id="intro-documents" name="documents" required />
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="intro-exams">Вступні іспити / творчі конкурси:</label>
                                <input class="form__input" type="text" id="intro-exams" name="exams" required />
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="intro-results">Оприлюднення рейтингів / зарахування:</label>
                                <input class="form__input" type="text" id="intro-results" name="results" required />
                            </div>

                            <button type="submit" class="btn">Оновити строки</button>
                        </form>
                        <div id="intro-status" class="form__status"></div>
                    </div>
                    <!-- Форма Адміністрації -->
                    <div id="administration-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Редагування керівництва коледжу</h3>
                            <p class="forms-content__desc">
                                Оберіть працівника зі списку для редагування його даних або залиште варіант "Новий співробітник",
                                щоб створити новий запис.
                            </p>
                        </div>
                        <form class="form" id="form-administration">
                            <input type="hidden" name="form_type" value="administration" />
                            <input type="hidden" id="admin-id" name="id" value="" />
                            <div class="form__group">
                                <label class="form__label" for="admin-select">Оберіть співробітника:</label>
                                <select id="admin-select" class="form__input">
                                    <option value="new">-- Додати нового співробітника --</option>
                                </select>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="admin-pos">Посада керівника:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="admin-pos"
                                    name="position"
                                    placeholder="Наприклад: Заступник директора з навчальної роботи"
                                    required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="admin-name">ПІБ керівника:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="admin-name"
                                    name="name"
                                    placeholder="Наприклад: Скобало Роман Євстахійович"
                                    required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="admin-img">Шлях до зображення (або назва файлу):</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="admin-img"
                                    name="image"
                                    placeholder="Наприклад: /assets/img/administration/head-second.jpg"
                                    required />
                            </div>

                            <div class="form__group form__group-textarea">
                                <label class="form__label" for="admin-text">Додаткова інформація (необов'язково):</label>
                                <textarea
                                    class="form__textarea"
                                    id="admin-text"
                                    name="text"
                                    placeholder="На посаді директора з... обраний більшістю голосів..."
                                    rows="4"></textarea>
                            </div>

                            <button type="submit" class="btn">Зберегти</button>
                        </form>
                        <div id="admin-status" class="form__status"></div>
                    </div>
                    <!-- Форма Новин -->
                    <div id="news-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Опублікувати нову новину</h3>
                            <p class="forms-content__desc">Заповніть форму, щоб додати нову новину.</p>
                        </div>
                        <form class="form" id="form-news">
                            <input type="hidden" name="form_type" value="news" />
                            
                            <div class="form__group">
                                <label class="form__label" for="news-select">Оберіть новину для дії:</label>
                                    <select id="news-select" class="form__input">
                                        <option value="new">-- Створити нову новину --</option>
                                    </select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="news-id">Короткий ID (англійською, для посилання):</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="news-id"
                                    name="id"
                                    placeholder="Наприклад: pedrada-june або koncert"
                                    required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="news-title">Заголовок новини:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="news-title"
                                    name="title"
                                    placeholder="Введіть назву події..."
                                    required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="news-date">Дата публікації:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="news-date"
                                    name="date"
                                    placeholder="Наприклад: 24.06.2026"
                                    required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="news-img">Шлях до обкладинки новини:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="news-img"
                                    name="image"
                                    value="/assets/img/main/news/inside.jpg"
                                    required />
                            </div>

                            <div class="form__group form__group-textarea">
                                <label class="form__label" for="news-text">Повний текст новини:</label>
                                <textarea
                                    class="form__textarea"
                                    id="news-text"
                                    name="text"
                                    placeholder="Текст оголошення чи статті..."
                                    rows="6"
                                    required></textarea>
                            </div>

                            <button type="submit" class="btn">Опублікувати новину</button>
                            <button type="button" id="news-delete-btn" class="btn btn--danger" style="background-color: #d9534f; color: white; display: none;">Видалити новину</button>
                        </form>
                        <div id="news-status" class="form__status"></div>
                    </div>
                    <!-- Форма Стратегії -->
                    <div id="strategy-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Документи сторінки "Стратегія розвитку"</h3>
                            <p class="forms-content__desc">
                                Оберіть документ зі списку для редагування або запишіть "Новий документ", щоб додати новий документ
                                на сторінку.
                            </p>
                        </div>
                        <form class="form" id="form-strategy">
                            <input type="hidden" name="form_type" value="strategy_page" />
                            <input type="hidden" id="strat-index" name="strat_index" value="-1" />

                            <div class="form__group">
                                <label class="form__label" for="strat-item-select">Оберіть документ для редагування:</label>
                                <select id="strat-item-select" class="form__input">
                                    <option value="new">-- Додати новий документ --</option>
                                </select>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="strat-title">Назва документа:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="strat-title"
                                    name="title"
                                    placeholder="Наприклад: Стратегія розвитку коледжу на 2026-2030 роки"
                                    required />
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="strat-url">Шлях до файлу PDF:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="strat-url"
                                    name="url"
                                    placeholder="Наприклад: /assets/documents/strategy/file.pdf"
                                    required />
                            </div>
                            <button type="submit" class="btn">Зберегти</button>
                        </form>
                        <div id="strat-status" class="form__status"></div>
                    </div>
                    <!-- Форма Абітурієнтові -->
                    <div id="admission-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Документи та медіа для абітурієнтів</h3>
                            <p class="forms-content__desc">
                                Оберіть розділ, тип документу та елемент для редагування або створення нового.
                            </p>
                        </div>
                        <div class="form">
                            <div class="form__group">
                                <label class="form__label" for="adm-cat-select">Оберіть категорію розділу:</label>
                                <select id="adm-cat-select" class="form__input">
                                    <option value="annonounce">Оголошення</option>
                                    <option value="rules">Правила прийому</option>
                                    <option value="polozhennya">Положення</option>
                                    <option value="submission">Порядок подання та розгляду заяв в електронній формі</option>
                                    <option value="requirements">Вимоги до вступу та відео</option>
                                    <option value="schedule">Розклад консультацій та вступних випробувань</option>
                                    <option value="results">Результати вступних випробувань</option>
                                    <option value="rating">Рейтинг</option>
                                    <option value="orders">Накази про зарахування</option>
                                </select>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="adm-subcat-select">Оберіть тип контенту:</label>
                                <select id="adm-subcat-select" class="form__input">
                                    <option value="current">Документи</option>
                                    <option value="video">Відеоматеріали</option>
                                </select>
                            </div>
                            <div class="form__group">
                                <label class="form__label" for="adm-item-select">Оберіть елемент для дії:</label>
                                <select id="adm-item-select" class="form__input">
                                    <option value="new">-- Додати новий запис --</option>
                                </select>
                            </div>
                            <form class="form" id="form-admission">
                                <input type="hidden" name="form_type" value="admission_page" />
                                <input type="hidden" id="adm-index" name="adm_index" value="-1" />

                                <div class="form__group">
                                    <label class="form__label" for="adm-title">Назва (документа чи відео):</label>
                                    <input
                                        class="form__input"
                                        type="text"
                                        id="adm-title"
                                        name="title"
                                        placeholder="Наприклад: Правила прийому 2026 (PDF)"
                                        required />
                                </div>
                                <div class="form__group">
                                    <label class="form__label" for="adm-url">Посилання (Шлях до PDF або URL YouTube):</label>
                                    <input
                                        class="form__input"
                                        type="text"
                                        id="adm-url"
                                        name="url"
                                        placeholder="Наприклад: /assets/documents/... або посилання на YouTube"
                                        required />
                                </div>
                                <button type="submit" class="btn">Зберегти</button>
                                <button type="button" id="adm-delete-btn" class="btn btn--danger" style="background-color: #d9534f; color: white; display: none;">Видалити запис</button>
                            </form>
                            <div id="adm-status" class="form__status"></div>
                        </div>
                    </div>
                    <!-- Форма Студенту -->
                    <div id="students-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Інформація для студентів</h3>
                            <p class="forms-content__desc section-desc">
                                Керування розділами, підрозділами та документами для здобувачів освіти.
                            </p>
                        </div>
                        <form class="form" id="form-students">
                            <input type="hidden" name="form_type" value="students_page" />
                            <input type="hidden" id="stud-index" name="stud_index" value="-1" />

                            <div class="form__group">
                                <label class="form__label" for="stud-cat-select">Оберіть розділ:</label>
                                <select id="stud-cat-select" class="form__input">
                                    <option value="schedule_classes">Розклад занять</option>
                                    <option value="schedule_exams">Розклад сесії</option>
                                    <option value="academic_rating">Рейтинг успішності</option>
                                    <option value="schedule_year">Графік освітнього процесу</option>
                                    <option value="student_government">Студентське самоврядування</option>
                                    <option value="student_rules">Правила поведінки здобувачів освіти</option>
                                    <option value="practical_education">Практичне навчання</option>
                                    <option value="choise_lessions">Каталог вибіркових дисциплін</option>
                                    <option value="lession_base">Комплекси навчально-методичного забезпечення</option>
                                </select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="stud-sec-select">Оберіть підрозділ (секцію):</label>
                                <select id="stud-sec-select" class="form__input"></select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="stud-sec-title">Назва обраного підрозділу:</label>
                                <input class="form__input" type="text" id="stud-sec-title" name="section_title" placeholder="Наприклад: Розклад занять" required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="stud-item-select">Оберіть документ для дії:</label>
                                <select id="stud-item-select" class="form__input">
                                    <option value="new">-- Додати новий запис --</option>
                                </select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="stud-title">Назва документа:</label>
                                <input class="form__input" type="text" id="stud-title" name="title" placeholder="Наприклад: Розклад на семестр (PDF)" required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="stud-url">Посилання на документ (PDF):</label>
                                <input class="form__input" type="text" id="stud-url" name="url" placeholder="Наприклад: /assets/documents/students/..." required />
                            </div>

                            <button type="submit" class="btn">Зберегти зміни</button>
                            <button type="button" id="stud-delete-item-btn" class="btn btn--danger" style="background-color: #d9534f; color: white; display: none;">Видалити документ</button>
                            <button type="button" id="stud-delete-section-btn" class="btn btn--danger" style="background-color: #c9302c; color: white; display: none;">Видалити весь підрозділ</button>
                        </form>
                        <div id="stud-status" class="form__status"></div>
                    </div>
                    <!-- Форма Якість освіти -->
                    <div id="quality-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Забезпечення якості освіти</h3>
                            <p class="forms-content__desc section-desc">
                                Керування моніторингом, опитуваннями, академічною доброчесністю та стейкхолдерами.
                            </p>
                        </div>
                        <form class="form" id="form-quality">
                            <input type="hidden" name="form_type" value="quality_page" />
                            <input type="hidden" id="qual-index" name="qual_index" value="-1" />

                            <div class="form__group">
                                <label class="form__label" for="qual-cat-select">Оберіть розділ:</label>
                                <select id="qual-cat-select" class="form__input">
                                    <option value="monitoring">Моніторинг якості освіти</option>
                                    <option value="survey">Анкетування</option>
                                    <option value="qualification">Акредитація</option>
                                    <option value="atestation">Атестація викладачів</option>
                                    <option value="integrity">Академічна доброчесність</option>
                                    <option value="stakeholders">Співпраця зі стейкхолдерами</option>
                                    <option value="educational_components">Перелік освітніх компонентів</option>
                                </select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="qual-sec-select">Оберіть підрозділ (секцію):</label>
                                <select id="qual-sec-select" class="form__input"></select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="qual-sec-title">Назва обраного підрозділу:</label>
                                <input class="form__input" type="text" id="qual-sec-title" name="section_title" placeholder="Наприклад: Результати опитування" required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="qual-item-select">Оберіть документ для дії:</label>
                                <select id="qual-item-select" class="form__input">
                                    <option value="new">-- Додати новий запис --</option>
                                </select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="qual-title">Назва документа:</label>
                                <input class="form__input" type="text" id="qual-title" name="title" placeholder="Наприклад: Кодекс академічної доброчесності" required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="qual-url">Посилання на документ (PDF):</label>
                                <input class="form__input" type="text" id="qual-url" name="url" placeholder="Наприклад: /assets/documents/quality/code.pdf" required />
                            </div>

                            <button type="submit" class="btn">Зберегти зміни</button>
                            <button type="button" id="qual-delete-item-btn" class="btn btn--danger" style="background-color: #d9534f; color: white; display: none;">Видалити документ</button>
                            <button type="button" id="qual-delete-section-btn" class="btn btn--danger" style="background-color: #c9302c; color: white; display: none;">Видалити весь підрозділ</button>
                        </form>
                        <div id="qual-status" class="form__status"></div>
                    </div>
                    <!-- Форма Документи -->
                    <div id="documents-section" class="forms-content">
                        <div class="forms-content__header">
                            <h3 class="title">Офіційні документи установи</h3>
                            <p class="forms-content__desc section-desc">
                                Керування статутами, положеннями, ліцензіями та наказами коледжу.
                            </p>
                        </div>
                        <form class="form" id="form-documents">
                            <input type="hidden" name="form_type" value="documents_page" />
                            <input type="hidden" id="doc-id" name="doc_id" value="-1" />

                            <div class="form__group">
                                <label class="form__label" for="doc-cat-select">Оберіть категорію документа:</label>
                                <select id="doc-cat-select" name="category" class="form__input">
                                    <option value="statuts">Статути</option>
                                    <option value="polozhennya">Положення</option>
                                    <option value="orders">Накази</option>
                                    <option value="educational_professional_plans">Освітньо-професійні програми</option>
                                    <option value="license">Ліцензії та сертифікати</option>
                                    <option value="inside_rules">Колективний договір та правила внутрішнього трудового розпорядку</option>
                                    <option value="diplom">Порядок видачі дублікату диплому</option>
                                    <option value="anti_corruption">Антикорупція</option>
                                    <option value="materialne">Матеріально-технічне забезпечення</option>
                                    <option value="financial">Фінансові документи</option>
                                    <option value="reports">Звіти</option>
                                </select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="doc-item-select">Оберіть документ для редагування:</label>
                                <select id="doc-item-select" class="form__input">
                                    <option value="new">-- Додати новий документ --</option>
                                </select>
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="doc-title">Назва документа:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="doc-title"
                                    name="title"
                                    placeholder="Наприклад: Положення про педагогічну раду"
                                    required />
                            </div>

                            <div class="form__group">
                                <label class="form__label" for="doc-url">Шлях до PDF-файлу:</label>
                                <input
                                    class="form__input"
                                    type="text"
                                    id="doc-url"
                                    name="fileUrl"
                                    placeholder="Наприклад: /assets/documents/documents-box/..."
                                    required />
                            </div>

                            <button type="submit" class="btn">Зберегти документ</button>
                            <button type="button" id="doc-delete-btn" class="btn btn--danger" style="background-color: #d9534f; color: white; display: none;">Видалити документ</button>
                        </form>
                        <div id="doc-status" class="form__status"></div>
                    </div>
                </div>
            </main>
            <footer class="footer" id="contacts">
                <div class="footer__container">
                    <div class="footer-label">
                        <div class="footer-label__logo">
                            <div class="footer-label__logo-img">
                                <img alt="logo" src="/assets/img/header_img/logo.png" />
                                <img />
                            </div>
                            <h2 class="footer-label__logo-title">Львівський музичний фаховий коледж ім.С.П.Людкевича</h2>
                        </div>
                        <p class="footer-label__text">
                            Один із найстаріших та найпрестижніших музичних закладів України, який уже понад сто років є серцем
                            класичної та сучасної музичної освіти Галичини.
                        </p>
                    </div>
                    <div class="contacts-physical">
                        <h3 class="contacts-physical__title">Контактна інформація</h3>
                        <ul class="contacts-physical__list">
                            <li class="contacts-physical__item">
                                <svg width="40px" height="40px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 21C15.5 17.4 19 14.1764 19 10.2C19 6.22355 15.866 3 12 3C8.13401 3 5 6.22355 5 10.2C5 14.1764 8.5 17.4 12 21Z"
                                        stroke="#ffff"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M12 13C13.6569 13 15 11.6569 15 10C15 8.34315 13.6569 7 12 7C10.3431 7 9 8.34315 9 10C9 11.6569 10.3431 13 12 13Z"
                                        stroke="#ffff"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <a
                                    class="contacts-physical__link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    href="https://maps.app.goo.gl/PwHXffgbu78zUM426">
                                    79007, Україна,м.Львів, пл.Маркіяна Шашкевича, 5
                                </a>
                            </li>
                            <li class="contacts-physical__item">
                                <svg width="32px" height="32px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M13.5 2C13.5 2 15.8335 2.21213 18.8033 5.18198C21.7731 8.15183 21.9853 10.4853 21.9853 10.4853"
                                        stroke="#ffff"
                                        stroke-width="1.5"
                                        stroke-linecap="round" />
                                    <path
                                        d="M14.207 5.53564C14.207 5.53564 15.197 5.81849 16.6819 7.30341C18.1668 8.78834 18.4497 9.77829 18.4497 9.77829"
                                        stroke="#ffff"
                                        stroke-width="1.5"
                                        stroke-linecap="round" />
                                    <path
                                        d="M15.1007 15.0272L14.5569 14.5107L15.1007 15.0272ZM15.5562 14.5477L16.1 15.0642H16.1L15.5562 14.5477ZM17.9728 14.2123L17.5987 14.8623H17.5987L17.9728 14.2123ZM19.8833 15.312L19.5092 15.962L19.8833 15.312ZM20.4217 18.7584L20.9655 19.2749L20.4217 18.7584ZM19.0011 20.254L18.4573 19.7375L19.0011 20.254ZM17.6763 20.9631L17.7499 21.7095L17.6763 20.9631ZM7.81536 16.4752L8.35915 15.9587L7.81536 16.4752ZM3.00289 6.96594L2.25397 7.00613L2.25397 7.00613L3.00289 6.96594ZM9.47752 8.50311L10.0213 9.01963H10.0213L9.47752 8.50311ZM9.63424 5.6931L10.2466 5.26012L9.63424 5.6931ZM8.37326 3.90961L7.76086 4.3426V4.3426L8.37326 3.90961ZM5.26145 3.60864L5.80524 4.12516L5.26145 3.60864ZM3.69185 5.26114L3.14806 4.74462L3.14806 4.74462L3.69185 5.26114ZM11.0631 13.0559L11.6069 12.5394L11.0631 13.0559ZM15.6445 15.5437L16.1 15.0642L15.0124 14.0312L14.5569 14.5107L15.6445 15.5437ZM17.5987 14.8623L19.5092 15.962L20.2575 14.662L18.347 13.5623L17.5987 14.8623ZM19.8779 18.2419L18.4573 19.7375L19.5449 20.7705L20.9655 19.2749L19.8779 18.2419ZM17.6026 20.2167C16.1676 20.3584 12.4233 20.2375 8.35915 15.9587L7.27157 16.9917C11.7009 21.655 15.9261 21.8895 17.7499 21.7095L17.6026 20.2167ZM8.35915 15.9587C4.48303 11.8778 3.83285 8.43556 3.75181 6.92574L2.25397 7.00613C2.35322 8.85536 3.1384 12.6403 7.27157 16.9917L8.35915 15.9587ZM9.7345 9.32159L10.0213 9.01963L8.93372 7.9866L8.64691 8.28856L9.7345 9.32159ZM10.2466 5.26012L8.98565 3.47663L7.76086 4.3426L9.02185 6.12608L10.2466 5.26012ZM4.71766 3.09213L3.14806 4.74462L4.23564 5.77765L5.80524 4.12516L4.71766 3.09213ZM9.1907 8.80507C8.64691 8.28856 8.64622 8.28929 8.64552 8.29002C8.64528 8.29028 8.64458 8.29102 8.64411 8.29152C8.64316 8.29254 8.64219 8.29357 8.64121 8.29463C8.63924 8.29675 8.6372 8.29896 8.6351 8.30127C8.63091 8.30588 8.62646 8.31087 8.62178 8.31625C8.61243 8.32701 8.60215 8.33931 8.59116 8.3532C8.56918 8.38098 8.54431 8.41512 8.51822 8.45588C8.46591 8.53764 8.40917 8.64531 8.36112 8.78033C8.26342 9.0549 8.21018 9.4185 8.27671 9.87257C8.40742 10.7647 8.99198 11.9644 10.5193 13.5724L11.6069 12.5394C10.1793 11.0363 9.82761 10.1106 9.76086 9.65511C9.72866 9.43536 9.76138 9.31957 9.77432 9.28321C9.78159 9.26277 9.78635 9.25709 9.78169 9.26437C9.77944 9.26789 9.77494 9.27451 9.76738 9.28407C9.76359 9.28885 9.75904 9.29437 9.7536 9.30063C9.75088 9.30375 9.74793 9.30706 9.74476 9.31056C9.74317 9.31231 9.74152 9.3141 9.73981 9.31594C9.73896 9.31686 9.73809 9.31779 9.7372 9.31873C9.73676 9.3192 9.73608 9.31992 9.73586 9.32015C9.73518 9.32087 9.7345 9.32159 9.1907 8.80507ZM10.5193 13.5724C12.0422 15.1757 13.1923 15.806 14.0698 15.9485C14.5201 16.0216 14.8846 15.9632 15.1606 15.8544C15.2955 15.8012 15.4022 15.7387 15.4823 15.6819C15.5223 15.6535 15.5556 15.6266 15.5824 15.6031C15.5959 15.5913 15.6077 15.5803 15.618 15.5703C15.6232 15.5654 15.628 15.5606 15.6324 15.5562C15.6346 15.554 15.6367 15.5518 15.6387 15.5497C15.6397 15.5487 15.6407 15.5477 15.6417 15.5467C15.6422 15.5462 15.6429 15.5454 15.6431 15.5452C15.6438 15.5444 15.6445 15.5437 15.1007 15.0272C14.5569 14.5107 14.5576 14.51 14.5583 14.5093C14.5585 14.509 14.5592 14.5083 14.5596 14.5078C14.5605 14.5069 14.5614 14.506 14.5623 14.5051C14.5641 14.5033 14.5658 14.5015 14.5674 14.4998C14.5708 14.4965 14.574 14.4933 14.577 14.4904C14.583 14.4846 14.5885 14.4796 14.5933 14.4754C14.6028 14.467 14.6099 14.4616 14.6145 14.4584C14.6239 14.4517 14.6229 14.454 14.6102 14.459C14.5909 14.4666 14.5 14.4987 14.3103 14.4679C13.9077 14.4025 13.0391 14.0472 11.6069 12.5394L10.5193 13.5724ZM8.98565 3.47663C7.97206 2.04305 5.94384 1.80119 4.71766 3.09213L5.80524 4.12516C6.32808 3.57471 7.24851 3.61795 7.76086 4.3426L8.98565 3.47663ZM3.75181 6.92574C3.73038 6.52644 3.90425 6.12654 4.23564 5.77765L3.14806 4.74462C2.61221 5.30877 2.20493 6.09246 2.25397 7.00613L3.75181 6.92574ZM18.4573 19.7375C18.1783 20.0313 17.8864 20.1887 17.6026 20.2167L17.7499 21.7095C18.497 21.6357 19.1016 21.2373 19.5449 20.7705L18.4573 19.7375ZM10.0213 9.01963C10.9889 8.00095 11.0574 6.40678 10.2466 5.26012L9.02185 6.12608C9.44399 6.72315 9.37926 7.51753 8.93372 7.9866L10.0213 9.01963ZM19.5092 15.962C20.33 16.4345 20.4907 17.5968 19.8779 18.2419L20.9655 19.2749C22.2704 17.901 21.8904 15.6019 20.2575 14.662L19.5092 15.962ZM16.1 15.0642C16.4854 14.6584 17.086 14.5672 17.5987 14.8623L18.347 13.5623C17.2485 12.93 15.8861 13.1113 15.0124 14.0312L16.1 15.0642Z"
                                        fill="#ffff" />
                                </svg>
                                <p class="contacts-physical__link">Телефон для довідок: 032 261-23-48</p>
                            </li>
                            <li class="contacts-physical__item">
                                <svg
                                    width="32px"
                                    height="32px"
                                    viewBox="0 0 24 24"
                                    id="Layer_1"
                                    data-name="Layer 1"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <style>
                                            .cls-1 {
                                                fill: none;
                                                stroke: #ffff;
                                                stroke-miterlimit: 10;
                                                stroke-width: 1.91px;
                                            }
                                        </style>
                                    </defs>
                                    <circle class="cls-1" cx="12" cy="12" r="2.86" />
                                    <path
                                        class="cls-1"
                                        d="M14.86,8.18v6a1.67,1.67,0,0,0,1.67,1.67h0a1.64,1.64,0,0,0,1.48-.9,6.65,6.65,0,0,0,.63-3.67,6.69,6.69,0,1,0-4.23,7" />
                                    <rect class="cls-1" x="1.5" y="1.5" width="21" height="21" rx="3.82" />
                                </svg>
                                <p class="contacts-physical__link">e-mail: ldmu60@gmail.com</p>
                            </li>
                        </ul>
                    </div>
                    <div class="contacts-socials">
                        <h3 class="contacts-socials__title">Ми в соціальних мережах</h3>
                        <p class="contacts-socials__text">
                            Тут ми завжди ділимось останніми новинами, приєднайся і будь завжди в курсі мистецького життя коледжу.
                        </p>
                        <ul class="contacts-socials__list">
                            <li class="contacts-socials__item">
                                <a
                                    class="contacts-socials__link"
                                    href="https://www.facebook.com/groups/564024787294408?locale=uk_UA  "
                                    target="_blank"
                                    ><svg
                                        fill="#ffff"
                                        version="1.1"
                                        xmlns="http://www.w3.org/2000/svg"
                                        xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="40px"
                                        height="32px"
                                        viewBox="0 0 512 512"
                                        xml:space="preserve">
                                        <g id="7935ec95c421cee6d86eb22ecd11b7e3">
                                            <path
                                                style="display: inline"
                                                d="M283.122,122.174c0,5.24,0,22.319,0,46.583h83.424l-9.045,74.367h-74.379
                    c0,114.688,0,268.375,0,268.375h-98.726c0,0,0-151.653,0-268.375h-51.443v-74.367h51.443c0-29.492,0-50.463,0-56.302
                    c0-27.82-2.096-41.02,9.725-62.578C205.948,28.32,239.308-0.174,297.007,0.512c57.713,0.711,82.04,6.263,82.04,6.263
                    l-12.501,79.257c0,0-36.853-9.731-54.942-6.263C293.539,83.238,283.122,94.366,283.122,122.174z"></path>
                                        </g>
                                    </svg>
                                </a>
                            </li>
                            <li class="contacts-socials__item">
                                <a
                                    class="contacts-socials__link"
                                    href="https://youtube.com/channel/UCFPGfDAfLHIE6qyqKbAIOnQ?si=lx2GSS7ysH6p4259 "
                                    target="_blank">
                                    <svg
                                        width="40px"
                                        height="40px"
                                        viewBox="0 0 512 512"
                                        version="1.1"
                                        xmlns="http://www.w3.org/2000/svg"
                                        xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <title>youtube-filled</title>
                                        <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <g id="icon" fill="#ffff" transform="translate(42.666738, 106.667236)">
                                                <path
                                                    d="M214.304705,0.000543068834 C226.424729,0.0216871426 348.414862,0.444568619 380.010595,8.90219814 C398.378595,13.7775234 412.821262,28.1915286 417.749262,46.6329765 C426.309902,78.5811951 426.652328,143.739282 426.666025,148.900811 L426.666025,149.553735 C426.652328,154.730893 426.309902,220.084332 417.749262,252.032551 C412.821262,270.473998 398.378595,284.888004 380.010595,289.763329 C347.417102,298.488042 218.629945,298.662536 213.491496,298.666026 L213.175003,298.666026 C208.035726,298.662536 79.2276622,298.488042 46.6132622,289.763329 C28.2665955,284.888004 13.8025955,270.473998 8.89592883,252.032551 C0.355768832,220.084332 0.014162432,154.730893 0.000498176,149.553735 L0.000498176,148.900811 C0.014162432,143.739282 0.355768832,78.5811951 8.89592883,46.6329765 C13.8025955,28.1915286 28.2665955,13.7775234 46.6132622,8.90219814 C78.2292622,0.444568619 200.239662,0.0216871426 212.361662,0.000543068834 Z M169.685262,86.2714908 L169.685262,212.394036 L281.215929,149.226778 L169.685262,86.2714908 Z"
                                                    id="Shape"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </a>
                            </li>
                            <li class="contacts-socials__item">
                                <a
                                    class="contacts-socials__link"
                                    href="https://www.instagram.com/lmfk_liudkevych?igsh=MTM4ZjR1eGF6d3J4bg== "
                                    target="_blank">
                                    <svg
                                        width="40px"
                                        height="40px"
                                        viewBox="0 0 192 192"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none">
                                        <path
                                            stroke="#ffff"
                                            stroke-width="12"
                                            d="M96 162c-14.152 0-24.336-.007-32.276-.777-7.849-.761-12.87-2.223-16.877-4.741a36 36 0 0 1-11.33-11.329c-2.517-4.007-3.98-9.028-4.74-16.877C30.007 120.336 30 110.152 30 96c0-14.152.007-24.336.777-32.276.76-7.849 2.223-12.87 4.74-16.877a36 36 0 0 1 11.33-11.33c4.007-2.517 9.028-3.98 16.877-4.74C71.663 30.007 81.847 30 96 30c14.152 0 24.336.007 32.276.777 7.849.76 12.87 2.223 16.877 4.74a36 36 0 0 1 11.329 11.33c2.518 4.007 3.98 9.028 4.741 16.877.77 7.94.777 18.124.777 32.276 0 14.152-.007 24.336-.777 32.276-.761 7.849-2.223 12.87-4.741 16.877a36 36 0 0 1-11.329 11.329c-4.007 2.518-9.028 3.98-16.877 4.741-7.94.77-18.124.777-32.276.777Z" />
                                        <circle cx="96" cy="96" r="30" stroke="#ffff" stroke-width="12" />
                                        <circle cx="135" cy="57" r="9" fill="#ffff" />
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom__container">
                    <p class="footer-bottom__text">© 2026 ЛМФК.ім.С.П.Людкевича | Всі права захищено.</p>
                </div>
            </footer>
        </div>
        <button class="scroll-to-top" id="scrollToTopBtn" title="Нагору">
            <svg width="40px" height="40px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16 9L12 5M12 5L8 9M12 5V19" stroke="#ffff" stroke-width="2" stroke-linecap="round" />
            </svg>
        </button>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="/assets/js/admin.js"></script>
        <script src="/assets/js/main.js"></script>
    </body>
</html>