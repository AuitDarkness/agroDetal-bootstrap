<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Услуги компании АгроДеталь: производство запчастей для тракторов, комбайнов, навесного оборудования. Ремонт и обслуживание сельхозтехники.">
    <meta name="keywords" content="услуги, производство запчастей, ремонт сельхозтехники, обслуживание техники, запчасти для тракторов, запчасти для комбайнов">
    <title>Услуги - АгроДеталь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
</head>
<body>
    <?php include "includes/header.php"   ?>

    <!-- Заголовок страницы -->
    <header class="page-header py-5" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/service-1.jpg'); margin-top: 76px;">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 text-white fw-bold">Наши услуги</h1>
                    <p class="lead text-white mb-0">Полный спектр услуг для сельскохозяйственной техники</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Услуги -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="fw-bold text-success">Что мы предлагаем</h2>
                    <p class="text-muted">От производства запчастей до ремонта техники</p>
                </div>
            </div>
            
            <div class="row g-4 mb-5" id="tractor">
                <div class="col-lg-6">
                    <img src="assets/img/tractor-part-3.jpg" alt="Запчасти для тракторов" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-3">Запчасти для тракторов</h3>
                    <p class="lead mb-4">Производство и поставка оригинальных и аналоговых запчастей для тракторов всех марок.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Двигатели и компоненты</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Коробки передач и трансмиссии</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Ходовая часть и подвеска</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Гидравлические системы</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Электрическое оборудование</li>
                    </ul>
                    <a href="contacts.html" class="btn btn-success mt-3">Заказать консультацию</a>
                </div>
            </div>
            
            <div class="row g-4 mb-5" id="combine">
                <div class="col-lg-6 order-lg-2">
                    <img src="assets/img/combine-part-2.jpg" alt="Запчасти для комбайнов" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6 order-lg-1">
                    <h3 class="fw-bold mb-3">Запчасти для комбайнов</h3>
                    <p class="lead mb-4">Комплектующие для зерноуборочных, кормоуборочных и силосоуборочных комбайнов.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Режущие аппараты и ножи</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Молотилки и деки</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Элеваторы и транспортеры</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Соломотрясы и каскады</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Системы очистки и сепарации</li>
                    </ul>
                    <a href="contacts.html" class="btn btn-success mt-3">Заказать консультацию</a>
                </div>
            </div>
            
            <div class="row g-4 mb-5" id="attachments">
                <div class="col-lg-6">
                    <img src="assets/img/service-2.jpg" alt="Запчасти для навесного оборудования" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-3">Запчасти для навесного оборудования</h3>
                    <p class="lead mb-4">Детали для плугов, сеялок, культиваторов, борон, опрыскивателей и другого оборудования.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Рабочие органы (сошники, лемехи, диски)</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Рамы и каркасы</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Приводные системы</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Гидравлические компоненты</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Колеса и подшипниковые узлы</li>
                    </ul>
                    <a href="contacts.html" class="btn btn-success mt-3">Заказать консультацию</a>
                </div>
            </div>
            
            <div class="row g-4" id="repair">
                <div class="col-lg-6 order-lg-2">
                    <img src="assets/img/service-3.jpg" alt="Ремонт и обслуживание" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6 order-lg-1">
                    <h3 class="fw-bold mb-3">Ремонт и обслуживание</h3>
                    <p class="lead mb-4">Комплексные услуги по ремонту и техническому обслуживанию сельскохозяйственной техники.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Диагностика неисправностей</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Текущий и капитальный ремонт</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Восстановление изношенных деталей</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Сезонное обслуживание техники</li>
                        <li class="mb-2"><span class="text-success fw-bold">✓</span> Консультации по эксплуатации</li>
                    </ul>
                    <a href="contacts.html" class="btn btn-success mt-3">Заказать консультацию</a>
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php"   ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>