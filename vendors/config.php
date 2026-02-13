<?php
session_start();

// Параметры подключения к БД
$db_host = 'localhost';
$db_name = 'agrodetal';
$db_user = 'root';
$db_pass = '';

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Функция перенаправления
function redirect($url) {
    header("Location: $url");
    exit;
}

// Функция проверки авторизации
function isAdmin() {
    return isset($_SESSION['user_id']);
}

// Функция проверки прав администратора
function requireAdmin() {
    if (!isAdmin()) {
        redirect('login.php');
        exit;
    }
}

// Получение списка категорий запчастей
function getPartCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM part_categories ORDER BY sort_order, name");
    return $stmt->fetchAll();
}

// Получение списка запчастей по категории
function getPartTypesByCategory($pdo, $category_id) {
    $stmt = $pdo->prepare("SELECT * FROM part_types WHERE category_id = ? ORDER BY name");
    $stmt->execute([$category_id]);
    return $stmt->fetchAll();
}

// Валидация данных заказа
function validateOrderData($data) {
    $errors = [];
    
    if (empty($data['part_type'])) {
        $errors[] = 'Выберите вид запчасти';
    }
    
    if (empty($data['equipment'])) {
        $errors[] = 'Укажите предполагаемую технику';
    }
    
    if (empty($data['quantity']) || !is_numeric($data['quantity']) || $data['quantity'] <= 0) {
        $errors[] = 'Укажите корректное количество';
    }
    
    if (empty($data['customer_name'])) {
        $errors[] = 'Введите ФИО заказчика';
    }
    
    if (empty($data['work_address'])) {
        $errors[] = 'Введите адрес работ';
    }
    
    if (empty($data['phone'])) {
        $errors[] = 'Введите номер телефона';
    } elseif (!preg_match('/^[0-9\+\-\s\(\)]+$/', $data['phone'])) {
        $errors[] = 'Введите корректный номер телефона';
    }
    
    return $errors;
}

// Создание нового заказа
function createOrder($pdo, $data) {
    $sql = "INSERT INTO orders (part_type, equipment, quantity, customer_name, work_address, phone, status) 
            VALUES (:part_type, :equipment, :quantity, :customer_name, :work_address, :phone, 'new')";
    
    $stmt = $pdo->prepare($sql);
    
    return $stmt->execute([
        ':part_type' => $data['part_type'],
        ':equipment' => $data['equipment'],
        ':quantity' => $data['quantity'],
        ':customer_name' => $data['customer_name'],
        ':work_address' => $data['work_address'],
        ':phone' => $data['phone']
    ]);
}

// Получение всех заказов
function getAllOrders($pdo) {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

// Получение заказа по ID
function getOrderById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Обновление статуса заказа
function updateOrderStatus($pdo, $id, $status) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $id]);
}

// Удаление заказа
function deleteOrder($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    return $stmt->execute([$id]);
}

// Получение статистики заказов
function getOrdersStats($pdo) {
    $stats = [];
    
    // Общее количество
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $stats['total'] = $stmt->fetchColumn();
    
    // По статусам
    $stmt = $pdo->query("
        SELECT status, COUNT(*) as count 
        FROM orders 
        GROUP BY status
    ");
    $stats['by_status'] = $stmt->fetchAll();
    
    // За сегодня
    $stmt = $pdo->query("
        SELECT COUNT(*) 
        FROM orders 
        WHERE DATE(created_at) = CURDATE()
    ");
    $stats['today'] = $stmt->fetchColumn();
    
    return $stats;
}

// Авторизация пользователя
function login($pdo, $username, $password) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'] ?? $user['username'];
        $_SESSION['user_username'] = $user['username'];
        $_SESSION['is_admin'] = true;
        return true;
    }
    
    return false;
}

// Выход из системы
function logout() {
    session_destroy();
    redirect('index.php');
    exit;
}
?>