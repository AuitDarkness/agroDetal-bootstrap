<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="О компании АгроДеталь - производителе запчастей для сельскохозяйственной техники. Наша история, миссия и принципы работы.">
    <meta name="keywords" content="о компании, история, миссия, сельхоззапчасти, производитель запчастей">
    <title>О компании - АгроДеталь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
    <style>
        .page-header {
            min-height: 400px;
            display: flex;
            align-items: center;
            position: relative;
            background-size: cover;
            background-position: center;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.4));
        }
        
        .page-header .container {
            position: relative;
            z-index: 2;
        }
        
        .statistic-item {
            padding: 20px;
            transition: transform 0.3s ease;
        }
        
        .statistic-item:hover {
            transform: translateY(-5px);
        }
        
        .navbar-brand img {
            height: 40px;
            width: auto;
            margin-right: 10px;
        }
        
        @media (max-width: 768px) {
            .page-header {
                min-height: 300px;
                padding: 60px 0;
            }
            
            .display-4 {
                font-size: 2rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Навигация  -->
    <?php include "includes/header.php"   ?>


    <!-- Заголовок страницы -->
    <header class="page-header" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/img/about-bg.jpg') no-repeat center center; background-size: cover;">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 text-white fw-bold mb-4">О компании</h1>
                    <p class="lead text-white mb-0">Более 15 лет мы производим качественные запчасти для сельскохозяйственной техники</p>
                </div>
            </div>
        </div>
    </header>

    <!-- О компании -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="fw-bold text-success mb-4">Наша история</h2>
                    <p class="lead mb-4">Компания "АгроДеталь" была основана в 2008 году с целью обеспечения сельхозпроизводителей России качественными запчастями для техники.</p>
                    <p class="mb-3">Начав с небольшого цеха по производству деталей для тракторов МТЗ, сегодня мы являемся одним из ведущих производителей запчастей для сельскохозяйственной техники в Южном Федеральном округе.</p>
                    <p>За годы работы мы расширили ассортимент до 5000+ наименований, наладили собственное производство ключевых узлов и агрегатов, построили современные складские комплексы.</p>
                </div>
                <div class="col-lg-6">
                    <img src="assets/img/tractor-part-2.jpg" alt="Производство запчастей" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Миссия и ценности -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="fw-bold text-success">Наша миссия и ценности</h2>
                    <p class="text-muted">Принципы, которые руководят нашей работой</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-white shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-award" viewBox="0 0 16 16">
                                    <path d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68L9.669.864zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702 1.509.229z"/>
                                    <path d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1 4 11.794z"/>
                                </svg>
                            </div>
                            <h4 class="card-title text-success">Качество</h4>
                            <p class="card-text">Мы используем только сертифицированные материалы и современное оборудование. Каждая деталь проходит многоступенчатый контроль качества.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-white shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-shield-check" viewBox="0 0 16 16">
                                    <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                                    <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                </svg>
                            </div>
                            <h4 class="card-title text-success">Надежность</h4>
                            <p class="card-text">Наши запчасти работают в самых сложных условиях. Мы гарантируем долговечность и безотказность нашей продукции.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-white shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 70px; height: 70px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-person-check" viewBox="0 0 16 16">
                                    <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514ZM11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/>
                                    <path d="M8.256 14a4.474 4.474 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10c.26 0 .507.009.74.025.226-.341.496-.65.804-.918C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4s1 1 1 1h5.256Z"/>
                                </svg>
                            </div>
                            <h4 class="card-title text-success">Ответственность</h4>
                            <p class="card-text">Мы понимаем, что от качества нашей продукции зависит успех сельскохозяйственного сезона наших клиентов.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Статистика -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="statistic-item">
                        <div class="display-3 fw-bold text-success mb-2">15+</div>
                        <p class="text-muted mb-0">лет на рынке</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="statistic-item">
                        <div class="display-3 fw-bold text-success mb-2">5000+</div>
                        <p class="text-muted mb-0">наименований запчастей</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="statistic-item">
                        <div class="display-3 fw-bold text-success mb-2">150+</div>
                        <p class="text-muted mb-0">постоянных клиентов</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="statistic-item">
                        <div class="display-3 fw-bold text-success mb-2">24</div>
                        <p class="text-muted mb-0">часа на доставку по региону</p>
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