<?php
require_once '../vendors/config.php';
requireAdmin();

// Получение статистики
$stats = getOrdersStats($pdo);

// Получение всех заказов
$orders = getAllOrders($pdo);

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                if (isset($_POST['order_id'], $_POST['status'])) {
                    updateOrderStatus($pdo, $_POST['order_id'], $_POST['status']);
                }
                break;
            case 'delete_order':
                if (isset($_POST['order_id'])) {
                    deleteOrder($pdo, $_POST['order_id']);
                }
                break;
        }
        redirect('admin.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - АгроДеталь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <!-- Навигация админки -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-tools"></i> АгроДеталь - Админ-панель
            </span>
            <div class="d-flex">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username']) ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Выход
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        
        <!-- Статистика -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Всего заказов</h5>
                        <h2 class="display-4"><?= $stats['total'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">За сегодня</h5>
                        <h2 class="display-4"><?= $stats['today'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title">Новые</h5>
                        <h2 class="display-4">
                            <?php 
                            $new_count = 0;
                            foreach ($stats['by_status'] as $stat) {
                                if ($stat['status'] == 'new') $new_count = $stat['count'];
                            }
                            echo $new_count;
                            ?>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">В обработке</h5>
                        <h2 class="display-4">
                            <?php 
                            $processing_count = 0;
                            foreach ($stats['by_status'] as $stat) {
                                if ($stat['status'] == 'processing') $processing_count = $stat['count'];
                            }
                            echo $processing_count;
                            ?>
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Таблица заказов -->
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0">Список заказов</h4>
            </div>
            <div class="card-body">
                <?php if (empty($orders)): ?>
                    <p class="text-muted text-center py-4">Пока нет заказов</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Дата</th>
                                    <th>Заказчик</th>
                                    <th>Телефон</th>
                                    <th>Запчасть</th>
                                    <th>Техника</th>
                                    <th>Кол-во</th>
                                    <th>Статус</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?= $order['id'] ?></td>
                                    <td>
                                        <small><?= date('d.m.Y', strtotime($order['created_at'])) ?></small>
                                        <br>
                                        <small class="text-muted"><?= date('H:i', strtotime($order['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($order['customer_name']) ?></strong>
                                        <br>
                                        <small class="text-muted"><?= htmlspecialchars($order['work_address']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($order['phone']) ?></td>
                                    <td><?= htmlspecialchars($order['part_type']) ?></td>
                                    <td><?= htmlspecialchars($order['equipment']) ?></td>
                                    <td class="text-center fw-bold"><?= $order['quantity'] ?></td>
                                    <td>
                                        <form method="POST" action="" class="d-inline">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="new" <?= $order['status'] == 'new' ? 'selected' : '' ?>>Новый</option>
                                                <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>В обработке</option>
                                                <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Выполнен</option>
                                                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Отменен</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="view_order.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <form method="POST" action="" class="d-inline" onsubmit="return confirm('Удалить заказ?');">
                                            <input type="hidden" name="action" value="delete_order">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>