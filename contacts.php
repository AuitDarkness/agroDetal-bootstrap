<?php
require_once 'vendors/config.php';

$errors = [];
$success = false;

// Получаем категории для выпадающего списка
$categories = getPartCategories($pdo);

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_submit'])) {
    
    // Валидация данных
    $errors = validateOrderData($_POST);
    
    // Если ошибок нет, сохраняем в БД
    if (empty($errors)) {
        if (createOrder($pdo, $_POST)) {
            $success = true;
            $_POST = []; // Очищаем POST данные
        } else {
            $errors[] = 'Ошибка при сохранении заказа';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Контакты компании АгроДеталь. Адрес, телефон, email, схема проезда. Форма обратной связи для заказа запчастей и консультаций.">
    <meta name="keywords" content="контакты, адрес, телефон, email, схема проезда, форма обратной связи, заказ запчастей">
    <title>Контакты - АгроДеталь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
</head>
<body>
    <?php include "includes/header.php"; ?>

    <!-- Заголовок страницы -->
    <header class="page-header py-5" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/about-bg.jpg'); margin-top: 76px;">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 text-white fw-bold">Контакты</h1>
                    <p class="lead text-white mb-0">Свяжитесь с нами для заказа запчастей или консультации</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Контакты -->
    <section class="py-5">
        <div class="container">
            <!-- Сообщение об успешном заказе -->
            <?php if ($success): ?>
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto">
                    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        <h4 class="alert-heading">Спасибо за заказ!</h4>
                        <p class="mb-0">Ваш заказ успешно оформлен. Наш менеджер свяжется с вами в ближайшее время.</p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Вывод ошибок -->
            <?php if (!empty($errors)): ?>
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto">
                    <div class="alert alert-danger">
                        <h5 class="alert-heading">Ошибка!</h5>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="fw-bold text-success">Наши контакты</h2>
                    <p class="text-muted">Мы всегда рады помочь вам с выбором запчастей</p>
                </div>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
                                    <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z"/>
                                    <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                </svg>
                            </div>
                            <h4 class="card-title">Адрес</h4>
                            <p class="card-text">г. Ростов-на-Дону, ул. Сельскохозяйственная, 15</p>
                            <p class="card-text small text-muted">Производственный цех и офис находятся по одному адресу</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
                                    <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                                </svg>
                            </div>
                            <h4 class="card-title">Телефон</h4>
                            <p class="card-text">+7 (863) 123-45-67</p>
                            <p class="card-text">+7 (928) 123-45-67 (мобильный)</p>
                            <p class="card-text small text-muted">Пн-Пт: 9:00-18:00, Сб: 10:00-15:00</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                                </svg>
                            </div>
                            <h4 class="card-title">Email</h4>
                            <p class="card-text">info@agrodetal.ru</p>
                            <p class="card-text">sales@agrodetal.ru (отдел продаж)</p>
                            <p class="card-text">support@agrodetal.ru (техподдержка)</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="fw-bold mb-4">Заказ запчастей</h3>
                            <form method="POST" action="">
                                <!-- 1) Выпадающий список с видами запчастей -->
                                <div class="mb-3">
                                    <label for="part_type" class="form-label fw-bold">Вид запчасти <span class="text-danger">*</span></label>
                                    <select class="form-select" id="part_type" name="part_type" required>
                                        <option value="">-- Выберите вид запчасти --</option>
                                        <?php foreach ($categories as $category): ?>
                                            <optgroup label="<?= htmlspecialchars($category['name']) ?>">
                                                <?php
                                                $parts = getPartTypesByCategory($pdo, $category['id']);
                                                foreach ($parts as $part):
                                                ?>
                                                    <option value="<?= htmlspecialchars($part['name']) ?>" 
                                                        <?= (isset($_POST['part_type']) && $_POST['part_type'] == $part['name']) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($part['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <!-- 2) Предполагаемая техника -->
                                <div class="mb-3">
                                    <label for="equipment" class="form-label fw-bold">Предполагаемая техника <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="equipment" name="equipment" 
                                           placeholder="Например: МТЗ 82, John Deere 7830, Дон 1500"
                                           value="<?= htmlspecialchars($_POST['equipment'] ?? '') ?>" required>
                                </div>
                                
                                <!-- 3) Количество -->
                                <div class="mb-3">
                                    <label for="quantity" class="form-label fw-bold">Количество <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" 
                                           min="1" value="<?= htmlspecialchars($_POST['quantity'] ?? '1') ?>" required>
                                </div>
                                
                                <!-- 4) ФИО Заказчика -->
                                <div class="mb-3">
                                    <label for="customer_name" class="form-label fw-bold">ФИО Заказчика <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="customer_name" name="customer_name" 
                                           placeholder="Иванов Иван Иванович"
                                           value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>" required>
                                </div>
                                
                                <!-- 5) Адрес работ -->
                                <div class="mb-3">
                                    <label for="work_address" class="form-label fw-bold">Адрес работ <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="work_address" name="work_address" 
                                              rows="3" placeholder="Краснодарский край, г. Краснодар, ул. Сельхозтехники, д. 1" required><?= htmlspecialchars($_POST['work_address'] ?? '') ?></textarea>
                                </div>
                                
                                <!-- 6) Телефон заказчика -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-bold">Телефон <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           placeholder="+7 (XXX) XXX-XX-XX"
                                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                                </div>
                                
                                <!-- Согласие на обработку данных -->
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="agree" required>
                                    <label class="form-check-label" for="agree">Я согласен на обработку персональных данных</label>
                                </div>
                                
                                <input type="hidden" name="order_submit" value="1">
                                <button type="submit" class="btn btn-success btn-lg">Отправить заказ</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h3 class="fw-bold mb-4">Схема проезда</h3>
                            <div class="ratio ratio-16x9 mb-4">
                                <div class="bg-light d-flex align-items-center justify-content-center">
                                    <div class="text-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="currentColor" class="bi bi-map text-success" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M15.817.113A.5.5 0 0 1 16 .5v14a.5.5 0 0 1-.402.49l-5 1a.502.502 0 0 1-.196 0L5.5 15.01l-4.902.98A.5.5 0 0 1 0 15.5v-14a.5.5 0 0 1 .402-.49l5-1a.5.5 0 0 1 .196 0L10.5.99l4.902-.98a.5.5 0 0 1 .415.103zM10 1.91l-4-.8v12.98l4 .8V1.91zm1 12.98 4-.8V1.11l-4 .8v12.98zm-6-.8V1.11l-4 .8v12.98l4-.8z"/>
                                        </svg>
                                        <p class="mt-2">Карта проезда к офису</p>
                                    </div>
                                </div>
                            </div>
                            <h5 class="fw-bold">Как добраться:</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><span class="text-success fw-bold">✓</span> От ж/д вокзала: автобусы 7, 12, 22 до остановки "Сельскохозяйственная"</li>
                                <li class="mb-2"><span class="text-success fw-bold">✓</span> От аэропорта: такси или маршрутное такси 101</li>
                                <li class="mb-2"><span class="text-success fw-bold">✓</span> На личном транспорте: по ул. Московской до пересечения с ул. Сельскохозяйственной</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Валидация формы перед отправкой
        document.querySelector('form').addEventListener('submit', function(e) {
            const agree = document.getElementById('agree');
            if (!agree.checked) {
                e.preventDefault();
                alert('Необходимо согласиться на обработку персональных данных');
            }
        });
        
        // Маска для телефона
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (value.startsWith('7')) {
                    value = value.substring(1);
                }
                if (value.length > 0) {
                    let result = '+7';
                    if (value.length > 0) {
                        result += ' (' + value.substring(0, 3);
                    }
                    if (value.length >= 4) {
                        result += ') ' + value.substring(3, 6);
                    }
                    if (value.length >= 7) {
                        result += '-' + value.substring(6, 8);
                    }
                    if (value.length >= 9) {
                        result += '-' + value.substring(8, 10);
                    }
                    e.target.value = result;
                }
            }
        });
    </script>
</body>
</html>