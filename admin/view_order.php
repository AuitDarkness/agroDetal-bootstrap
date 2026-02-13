<?php
require_once '../vendors/config.php';
requireAdmin();

$id = $_GET['id'] ?? 0;
$order = getOrderById($pdo, $id);

if (!$order) {
    redirect('admin.php');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ #<?= $order['id'] ?> - АгроДеталь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Заказ #<?= $order['id'] ?></h1>
            <a href="admin.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Вернуться
            </a>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">Информация о заказе</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <th>Дата заказа:</th>
                                <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                            </tr>
                            <tr>
                                <th>Вид запчасти:</th>
                                <td><?= htmlspecialchars($order['part_type']) ?></td>
                            </tr>
                            <tr>
                                <th>Техника:</th>
                                <td><?= htmlspecialchars($order['equipment']) ?></td>
                            </tr>
                            <tr>
                                <th>Количество:</th>
                                <td><?= $order['quantity'] ?> шт.</td>
                            </tr>
                            <tr>
                                <th>Статус:</th>
                                <td>
                                    <?php
                                    $status_labels = [
                                        'new' => ['Новый', 'warning'],
                                        'processing' => ['В обработке', 'info'],
                                        'completed' => ['Выполнен', 'success'],
                                        'cancelled' => ['Отменен', 'danger']
                                    ];
                                    $status = $status_labels[$order['status']];
                                    ?>
                                    <span class="badge bg-<?= $status[1] ?>"><?= $status[0] ?></span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">Информация о клиенте</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <th>ФИО:</th>
                                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            </tr>
                            <tr>
                                <th>Телефон:</th>
                                <td><?= htmlspecialchars($order['phone']) ?></td>
                            </tr>
                            <tr>
                                <th>Адрес работ:</th>
                                <td><?= nl2br(htmlspecialchars($order['work_address'])) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>