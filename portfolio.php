<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Портфолио компании АгроДеталь - реализованные проекты, отзывы клиентов, примеры наших работ по производству запчастей для сельхозтехники.">
    <meta name="keywords" content="портфолио, проекты, отзывы, выполненные работы, сельхоззапчасти, примеры работ">
    <title>Портфолио - АгроДеталь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
</head>
<body>
    <?php include "includes/header.php"   ?>


    <!-- Заголовок страницы -->
    <header class="page-header py-5" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/about-bg.jpg'); margin-top: 76px;">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 text-white fw-bold">Портфолио</h1>
                    <p class="lead text-white mb-0">Наши проекты и отзывы довольных клиентов</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Проекты -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="fw-bold text-success">Реализованные проекты</h2>
                    <p class="text-muted">Примеры наших работ по производству и поставке запчастей</p>
                </div>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="assets/img/portfolio-1.jpg" class="card-img-top" alt="Поставка запчастей для агрохолдинга" height="250">
                        <div class="card-body p-4">
                            <h4 class="card-title">Поставка запчастей для агрохолдинга</h4>
                            <p class="card-text text-muted">Краснодарский край, 2022</p>
                            <p class="card-text">Комплексная поставка запчастей для парка из 50 тракторов и 15 комбайнов агрохолдинга "ЮгАгро". Включала двигатели, коробки передач и ходовую часть.</p>
                            <div class="badge bg-success bg-opacity-10 text-success p-2">Выполнено в срок</div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="assets/img/portfolio-2.jpg" class="card-img-top" alt="Модернизация парка техники" height="250">
                        <div class="card-body p-4">
                            <h4 class="card-title">Модернизация парка техники</h4>
                            <p class="card-text text-muted">Волгоградская область, 2023</p>
                            <p class="card-text">Проект по модернизации 30 тракторов МТЗ с заменой устаревших узлов на современные аналоги. Включал поставку и установку новых гидравлических систем.</p>
                            <div class="badge bg-success bg-opacity-10 text-success p-2">Экономия 40%</div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="assets/img/portfolio-3.jpg" class="card-img-top" alt="Сезонное обслуживание комбайнов" height="250">
                        <div class="card-body p-4">
                            <h4 class="card-title">Сезонное обслуживание комбайнов</h4>
                            <p class="card-text text-muted">Ростовская область, 2023</p>
                            <p class="card-text">Подготовка к уборочной кампании 25 зерноуборочных комбайнов. Замена режущих аппаратов, молотилок, подшипниковых узлов и других изношенных деталей.</p>
                            <div class="badge bg-success bg-opacity-10 text-success p-2">100% готовность</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Отзывы -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="fw-bold text-success">Отзывы клиентов</h2>
                    <p class="text-muted">Что говорят о нас наши партнеры</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card h-100 border-0 bg-white shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    ИК
                                </div>
                                <div>
                                    <h5 class="card-title mb-0">Иван Ковалев</h5>
                                    <p class="card-text text-muted small">Генеральный директор ООО "АгроПлюс"</p>
                                </div>
                            </div>
                            <p class="card-text">"Сотрудничаем с "АгроДеталь" более 5 лет. Качество запчастей всегда на высоте, доставка оперативная. Особенно ценно, что всегда можно получить консультацию по подбору аналогов, что позволяет существенно экономить."</p>
                            <div class="text-warning">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 bg-white shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    СП
                                </div>
                                <div>
                                    <h5 class="card-title mb-0">Сергей Петров</h5>
                                    <p class="card-text text-muted small">Главный инженер КФХ "Нива"</p>
                                </div>
                            </div>
                            <p class="card-text">"В прошлом сезоне заказали комплект запчастей для ремонта комбайнов. Все детали были в наличии, доставлены точно в срок. Техника отработала уборку без сбоев. Качество соответствует заявленному, цены адекватные."</p>
                            <div class="text-warning">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 bg-white shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    АМ
                                </div>
                                <div>
                                    <h5 class="card-title mb-0">Александр Морозов</h5>
                                    <p class="card-text text-muted small">Директор по производству агрохолдинга "Зерноград"</p>
                                </div>
                            </div>
                            <p class="card-text">"Работаем с "АгроДеталь" с 2020 года. За это время они доказали свою надежность как поставщик. Особенно впечатлил проект по модернизации нашего парка тракторов - техника стала работать эффективнее при снижении затрат на обслуживание."</p>
                            <div class="text-warning">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php"   ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>