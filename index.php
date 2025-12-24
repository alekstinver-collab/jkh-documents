<?php
session_start();

// Список отделов Wildberries
$departments = [
    'IT отдел' => [
        'head' => 'admin',
        'description' => 'Техническая поддержка, обслуживание оборудования, разработка ПО',
        'employees_count' => 3,
        'location' => 'Главный офис, 3 этаж'
    ],
    'Склад №1' => [
        'head' => 'ivanov',
        'description' => 'Основной склад хранения, приемка товаров',
        'employees_count' => 25,
        'location' => 'Промзона, складской комплекс А'
    ],
    'Склад №2' => [
        'head' => 'smirnov',
        'description' => 'Фулфилмент склад, упаковка и отправка заказов',
        'employees_count' => 30,
        'location' => 'Промзона, складской комплекс Б'
    ],
    'Техподдержка' => [
        'head' => 'petrova',
        'description' => 'Ремонт и обслуживание оборудования на складах',
        'employees_count' => 8,
        'location' => 'Сервисный центр'
    ],
    'Управление' => [
        'head' => 'sidorov',
        'description' => 'Административное управление, планирование, контроль',
        'employees_count' => 12,
        'location' => 'Главный офис, 5 этаж'
    ],
    'Логистика' => [
        'head' => '',
        'description' => 'Доставка заказов, управление транспортом',
        'employees_count' => 15,
        'location' => 'Логистический центр'
    ]
];

// Функция для бэкапа данных
function makeBackup() {
    global $departments;
    $data = [
        'users' => $GLOBALS['users'],
        'incidents' => isset($_SESSION['incidents']) ? $_SESSION['incidents'] : [],
        'blocked_users' => isset($_SESSION['blocked_users']) ? $_SESSION['blocked_users'] : [],
        'departments' => $departments
    ];
    return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

// Функция для восстановления из бэкапа
function restoreBackup($jsonData) {
    global $departments;
    $data = json_decode($jsonData, true);
    if ($data && isset($data['users'], $data['incidents'])) {
        $GLOBALS['users'] = $data['users'];
        $_SESSION['incidents'] = $data['incidents'];
        $_SESSION['blocked_users'] = $data['blocked_users'] ?? [];
        $departments = $data['departments'] ?? $departments;
        
        // Обновляем данные текущего пользователя в сессии
        if (isset($_SESSION['user_login']) && isset($data['users'][$_SESSION['user_login']])) {
            $_SESSION['user_data'] = $data['users'][$_SESSION['user_login']];
        }
        return true;
    }
    return false;
}

// Список пользователей (логин => данные)
$users = [
    'admin' => [
        'password' => 'admin123',
        'name' => 'Администратор Системы',
        'role' => 'admin',
        'department' => 'IT отдел',
        'email' => 'admin@wildberries.ru',
        'phone' => '+7 (999) 123-45-67',
        'failed_attempts' => 0,
        'last_failed' => null
    ],
    'ivanov' => [
        'password' => 'ivanov123',
        'name' => 'Иванов Иван Иванович',
        'role' => 'employee',
        'department' => 'Склад №1',
        'email' => 'ivanov@wildberries.ru',
        'phone' => '+7 (999) 234-56-78',
        'failed_attempts' => 0,
        'last_failed' => null
    ],
    'petrova' => [
        'password' => 'petrova123',
        'name' => 'Петрова Анна Сергеевна',
        'role' => 'technician',
        'department' => 'Техподдержка',
        'email' => 'petrova@wildberries.ru',
        'phone' => '+7 (999) 345-67-89',
        'failed_attempts' => 0,
        'last_failed' => null
    ],
    'sidorov' => [
        'password' => 'sidorov123',
        'name' => 'Сидоров Алексей Петрович',
        'role' => 'manager',
        'department' => 'Управление',
        'email' => 'sidorov@wildberries.ru',
        'phone' => '+7 (999) 456-78-90',
        'failed_attempts' => 0,
        'last_failed' => null
    ],
    'smirnov' => [
        'password' => 'smirnov123',
        'name' => 'Смирнов Дмитрий Олегович',
        'role' => 'employee',
        'department' => 'Склад №2',
        'email' => 'smirnov@wildberries.ru',
        'phone' => '+7 (999) 567-89-01',
        'failed_attempts' => 0,
        'last_failed' => null
    ]
];

// Инициализируем списоок заблокированных пользователей
if (!isset($_SESSION['blocked_users'])) {
    $_SESSION['blocked_users'] = [];
}

// Инициализируем данные инцидентов
if (!isset($_SESSION['incidents'])) {
    $_SESSION['incidents'] = [
        [
            'number' => 'WB-2024-001',
            'equipment' => 'Принтер этикеток',
            'description' => 'Не печатает этикетки, ошибка Paper Jam',
            'priority' => 'Высокая',
            'status' => 'В работе',
            'created' => date('d.m.Y H:i', strtotime('-2 days')),
            'created_by' => 'ivanov',
            'assigned_to' => 'petrova',
            'department' => 'Склад №1'
        ],
        [
            'number' => 'WB-2024-002',
            'equipment' => 'Сканер штрих-кодов',
            'description' => 'Не читает QR коды на коробках',
            'priority' => 'Средняя',
            'status' => 'Новая',
            'created' => date('d.m.Y H:i', strtotime('-1 day')),
            'created_by' => 'smirnov',
            'assigned_to' => '',
            'department' => 'Склад №2'
        ],
        [
            'number' => 'WB-2024-003',
            'equipment' => 'Сервер',
            'description' => 'Перегрев, самопроизвольные перезагрузки',
            'priority' => 'Критическая',
            'status' => 'В работе',
            'created' => date('d.m.Y H:i', strtotime('-3 hours')),
            'created_by' => 'admin',
            'assigned_to' => 'petrova',
            'department' => 'IT отдел'
        ]
    ];
}

// Обработка восстановления из бэкапа
if (isset($_POST['restore_backup']) && !empty($_POST['backup_json'])) {
    if (isset($_SESSION['user_login']) && isset($users[$_SESSION['user_login']]) && $users[$_SESSION['user_login']]['role'] == 'admin') {
        if (restoreBackup($_POST['backup_json'])) {
            $backup_message = "✅ Данные восстановлены из бэкапа!";
        } else {
            $backup_error = "❌ Ошибка восстановления: неверный формат JSON";
        }
    }
}

// Обработка смены пароля
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    if (isset($_SESSION['user_login']) && isset($users[$_SESSION['user_login']])) {
        $current_user_login = $_SESSION['user_login'];
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if ($users[$current_user_login]['password'] == $old_password) {
            if ($new_password == $confirm_password) {
                $users[$current_user_login]['password'] = $new_password;
                // Обновляем данные в сессии
                $_SESSION['user_data']['password'] = $new_password;
                $password_message = "✅ Пароль успешно изменен!";
            } else {
                $password_error = "❌ Новые пароли не совпадают";
            }
        } else {
            $password_error = "❌ Неверный текущий пароль";
        }
    }
}

// Обработка добавления нового пользователя (только для админа)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    if (isset($_SESSION['user_login']) && isset($users[$_SESSION['user_login']]) && $users[$_SESSION['user_login']]['role'] == 'admin') {
        $new_login = trim($_POST['new_login']);
        $new_password = $_POST['new_user_password'];
        $new_name = trim($_POST['new_name']);
        $new_role = $_POST['new_role'];
        $new_department = trim($_POST['new_department']);
        $new_email = trim($_POST['new_email']);
        $new_phone = trim($_POST['new_phone']);
        
        if (empty($new_login) || empty($new_password) || empty($new_name)) {
            $user_error = "❌ Заполните все обязательные поля";
        } elseif (isset($users[$new_login])) {
            $user_error = "❌ Пользователь с таким логином уже существует";
        } else {
            $users[$new_login] = [
                'password' => $new_password,
                'name' => $new_name,
                'role' => $new_role,
                'department' => $new_department,
                'email' => $new_email,
                'phone' => $new_phone,
                'failed_attempts' => 0,
                'last_failed' => null
            ];
            $user_message = "✅ Пользователь $new_name успешно добавлен!";
        }
    }
}

// Обработка удаления пользователя (только для админа, нельзя удалить себя)
if (isset($_GET['delete_user'])) {
    if (isset($_SESSION['user_login']) && isset($users[$_SESSION['user_login']]) && $users[$_SESSION['user_login']]['role'] == 'admin') {
        $user_to_delete = $_GET['delete_user'];
        if ($user_to_delete != $_SESSION['user_login']) {
            if (isset($users[$user_to_delete])) {
                unset($users[$user_to_delete]);
                // Удаляем из списка заблокированных если там есть
                if (in_array($user_to_delete, $_SESSION['blocked_users'])) {
                    $_SESSION['blocked_users'] = array_diff($_SESSION['blocked_users'], [$user_to_delete]);
                }
                $user_message = "✅ Пользователь удален!";
            }
        } else {
            $user_error = "❌ Нельзя удалить самого себя";
        }
    }
}

// Обработка блокировки пользователя (только для админа)
if (isset($_GET['block_user'])) {
    if (isset($_SESSION['user_login']) && isset($users[$_SESSION['user_login']]) && $users[$_SESSION['user_login']]['role'] == 'admin') {
        $user_to_block = $_GET['block_user'];
        if ($user_to_block != $_SESSION['user_login']) {
            if (isset($users[$user_to_block])) {
                if (!in_array($user_to_block, $_SESSION['blocked_users'])) {
                    $_SESSION['blocked_users'][] = $user_to_block;
                    $block_message = "✅ Пользователь $user_to_block заблокирован!";
                } else {
                    $block_error = "⚠️ Пользователь уже заблокирован";
                }
            }
        } else {
            $block_error = "❌ Нельзя заблокировать самого себя";
        }
    }
}

// Обработка разблокировки пользователя (только для админа)
if (isset($_GET['unblock_user'])) {
    if (isset($_SESSION['user_login']) && isset($users[$_SESSION['user_login']]) && $users[$_SESSION['user_login']]['role'] == 'admin') {
        $user_to_unblock = $_GET['unblock_user'];
        if (in_array($user_to_unblock, $_SESSION['blocked_users'])) {
            $_SESSION['blocked_users'] = array_diff($_SESSION['blocked_users'], [$user_to_unblock]);
            $block_message = "✅ Пользователь $user_to_unblock разблокирован!";
        } else {
            $block_error = "⚠️ Пользователь не был заблокирован";
        }
    }
}

// Обработка добавления нового отдела (только для админа)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_department'])) {
    if (isset($_SESSION['user_login']) && isset($users[$_SESSION['user_login']]) && $users[$_SESSION['user_login']]['role'] == 'admin') {
        $new_dept_name = trim($_POST['new_dept_name']);
        $new_dept_description = trim($_POST['new_dept_description']);
        $new_dept_head = trim($_POST['new_dept_head']);
        $new_dept_location = trim($_POST['new_dept_location']);
        
        if (empty($new_dept_name)) {
            $dept_error = "❌ Введите название отдела";
        } elseif (isset($departments[$new_dept_name])) {
            $dept_error = "❌ Отдел с таким названием уже существует";
        } else {
            // Считаем сотрудников в отделе
            $employees_count = 0;
            foreach ($users as $user) {
                if ($user['department'] == $new_dept_name) {
                    $employees_count++;
                }
            }
            
            $departments[$new_dept_name] = [
                'head' => $new_dept_head,
                'description' => $new_dept_description,
                'employees_count' => $employees_count,
                'location' => $new_dept_location
            ];
            $dept_message = "✅ Отдел '$new_dept_name' успешно добавлен!";
        }
    }
}

// Вход в систему
if (!isset($_SESSION['logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $login = $_POST['login'] ?? '';
        $pass = $_POST['password'] ?? '';
        
        // Проверяем, заблокирован ли пользователь
        if (in_array($login, $_SESSION['blocked_users'])) {
            $error = "❌ Ваш аккаунт заблокирован! Обратитесь к администратору.";
        } elseif (isset($users[$login])) {
            if ($pass == $users[$login]['password']) {
                // Успешный вход
                $_SESSION['logged_in'] = true;
                $_SESSION['user_login'] = $login;
                $_SESSION['user_data'] = $users[$login];
                // Сбрасываем счетчик неудачных попыток
                $users[$login]['failed_attempts'] = 0;
                $users[$login]['last_failed'] = null;
                header('Location: index.php');
                exit;
            } else {
                // Неверный пароль
                $users[$login]['failed_attempts']++;
                $users[$login]['last_failed'] = time();
                
                // Проверяем количество неудачных попыток
                if ($users[$login]['failed_attempts'] >= 3) {
                    // Блокируем пользователя
                    if (!in_array($login, $_SESSION['blocked_users'])) {
                        $_SESSION['blocked_users'][] = $login;
                        $error = "❌ Аккаунт заблокирован из-за 3 неудачных попыток входа!";
                    } else {
                        $error = "❌ Ваш аккаунт уже заблокирован!";
                    }
                } else {
                    $remaining = 3 - $users[$login]['failed_attempts'];
                    $error = "❌ Неверный пароль! Осталось попыток: $remaining";
                }
            }
        } else {
            $error = "❌ Неверный логин или пароль!";
        }
    }
    
    // Показываем форму входа
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Wildberries - Вход</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: Arial; margin: 0; padding: 0; background: linear-gradient(135deg, #ff6b00 0%, #ff8c42 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
            .login-box { width: 450px; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
            h1 { color: #ff6b00; text-align: center; margin-bottom: 10px; }
            h3 { color: #666; text-align: center; margin-bottom: 30px; font-weight: normal; }
            input { width: 100%; padding: 12px; margin: 10px 0; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; transition: border 0.3s; }
            input:focus { border-color: #ff6b00; outline: none; }
            button { width: 100%; background: #ff6b00; color: white; padding: 14px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; margin-top: 10px; transition: background 0.3s; }
            button:hover { background: #e55a00; }
            .error { color: #ff4444; background: #ffeaea; padding: 12px; border-radius: 5px; margin: 10px 0; text-align: center; border-left: 5px solid #ff4444; }
            .warning { color: #ff8800; background: #fff3cd; padding: 12px; border-radius: 5px; margin: 10px 0; text-align: center; border-left: 5px solid #ff8800; }
            .users-list { margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px; border-left: 5px solid #ff6b00; }
            .users-list h3 { color: #333; margin-bottom: 15px; }
            .user-item { margin: 8px 0; padding: 10px; background: white; border-radius: 5px; border: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
            .user-item strong { color: #ff6b00; }
            .blocked-badge { background: #ff4444; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px; margin-left: 10px; }
            .failed-attempts { font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h1>🏬 Wildberries</h1>
            <h3>Система учёта поломок оборудования</h3>
            
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            
            <form method="POST">
                <input type="text" name="login" placeholder="Введите логин" required>
                <input type="password" name="password" placeholder="Введите пароль" required>
                <button type="submit">🔑 Войти в систему</button>
            </form>
            
            <div class="users-list">
                <h3>📋 Тестовые пользователи:</h3>
                <?php foreach ($users as $login => $data): 
                    $is_blocked = in_array($login, $_SESSION['blocked_users']);
                ?>
                <div class="user-item">
                    <div>
                        <strong><?php echo $login; ?></strong> - <?php echo $data['name']; ?> (<?php echo $data['role']; ?>)
                        <?php if ($is_blocked): ?>
                            <span class="blocked-badge">🚫 Заблокирован</span>
                        <?php endif; ?>
                        <br>
                        <small>Пароль: <code><?php echo $data['password']; ?></code></small>
                        <?php if ($data['failed_attempts'] > 0): ?>
                            <div class="failed-attempts">Неудачных попыток: <?php echo $data['failed_attempts']; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Проверяем, что пользователь существует (на случай если его удалили из базы)
if (!isset($_SESSION['user_login']) || !isset($users[$_SESSION['user_login']])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Проверяем, заблокирован ли пользователь
if (in_array($_SESSION['user_login'], $_SESSION['blocked_users'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$current_user = $_SESSION['user_data'] ?? $users[$_SESSION['user_login']];

// Если нажали "Выйти"
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Добавление новой поломки
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_incident'])) {
    $new_incident = [
        'number' => 'WB-' . date('Y-m-d') . '-' . str_pad(count($_SESSION['incidents']) + 1, 3, '0', STR_PAD_LEFT),
        'equipment' => $_POST['equipment'],
        'description' => $_POST['description'],
        'priority' => $_POST['priority'],
        'status' => 'Новая',
        'created' => date('d.m.Y H:i'),
        'created_by' => $_SESSION['user_login'],
        'assigned_to' => '',
        'department' => $current_user['department']
    ];
    $_SESSION['incidents'][] = $new_incident;
    $success = "✅ Заявка добавлена: " . $new_incident['number'];
}

// Назначение задачи технику (только для менеджера и админа)
if (isset($_GET['assign']) && ($current_user['role'] == 'manager' || $current_user['role'] == 'admin')) {
    $incident_num = $_GET['assign'];
    $tech = $_GET['tech'] ?? '';
    
    foreach ($_SESSION['incidents'] as &$incident) {
        if ($incident['number'] == $incident_num) {
            $incident['assigned_to'] = $tech;
            $incident['status'] = 'В работе';
            break;
        }
    }
}

// Изменение статуса (для техника и админа)
if (isset($_GET['status_change']) && ($current_user['role'] == 'technician' || $current_user['role'] == 'admin')) {
    $incident_num = $_GET['status_change'];
    $new_status = $_GET['new_status'] ?? '';
    
    foreach ($_SESSION['incidents'] as &$incident) {
        if ($incident['number'] == $incident_num) {
            $incident['status'] = $new_status;
            if ($new_status == 'Выполнено') {
                $incident['completed_at'] = date('d.m.Y H:i');
            }
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Wildberries - Система</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; color: #333; line-height: 1.6; }
        .header { background: linear-gradient(135deg, #ff6b00 0%, #ff8c42 100%); color: white; padding: 25px 0; box-shadow: 0 4px 12px rgba(255,107,0,0.2); position: relative; }
        .header-content { max-width: 1400px; margin: 0 auto; padding: 0 30px; }
        .user-info { float: right; background: rgba(255,255,255,0.15); padding: 10px 20px; border-radius: 25px; font-size: 14px; backdrop-filter: blur(10px); }
        .menu { background: #2c3e50; padding: 0; margin: 0; }
        .menu ul { list-style: none; max-width: 1400px; margin: 0 auto; padding: 0 30px; display: flex; }
        .menu li { flex: 1; }
        .menu a { display: block; color: white; text-align: center; padding: 18px 10px; text-decoration: none; transition: all 0.3s; border-bottom: 4px solid transparent; font-weight: 500; }
        .menu a:hover { background: rgba(255,255,255,0.1); border-bottom-color: #ff6b00; }
        .container { max-width: 1400px; margin: 30px auto; padding: 0 30px; }
        .card { background: white; padding: 30px; margin: 30px 0; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); border: 1px solid #e9ecef; }
        h1 { font-size: 28px; margin-bottom: 5px; }
        h2 { color: #2c3e50; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #eee; font-size: 22px; }
        h3 { color: #34495e; margin: 20px 0 15px; font-size: 18px; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 20px; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        th { background: #2c3e50; color: white; padding: 16px 12px; text-align: left; font-weight: 600; }
        td { padding: 14px 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:hover { background: #f8f9fa; }
        .priority-high { border-left: 5px solid #ff4444; background: #fff5f5; }
        .priority-medium { border-left: 5px solid #ffaa00; background: #fffaf0; }
        .priority-low { border-left: 5px solid #00c851; background: #f8fff9; }
        .status-new { color: #007bff; font-weight: 600; }
        .status-inwork { color: #ff8800; font-weight: 600; }
        .status-done { color: #00c851; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 14px; margin: 10px 0 20px; border: 2px solid #e9ecef; border-radius: 10px; font-size: 16px; transition: all 0.3s; }
        input:focus, select:focus, textarea:focus { border-color: #ff6b00; outline: none; box-shadow: 0 0 0 3px rgba(255,107,0,0.1); }
        button { background: #ff6b00; color: white; padding: 14px 28px; border: none; border-radius: 10px; font-size: 16px; cursor: pointer; transition: all 0.3s; font-weight: 600; }
        button:hover { background: #e55a00; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(255,107,0,0.3); }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin: 30px 0; }
        .stat-box { background: white; padding: 25px; border-radius: 12px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-top: 5px solid #ff6b00; }
        .stat-box h3 { color: #666; margin-bottom: 15px; font-size: 16px; }
        .stat-box p { font-size: 36px; font-weight: 700; color: #2c3e50; }
        .role-admin { color: #ff4444; font-weight: 700; }
        .role-manager { color: #007bff; font-weight: 700; }
        .role-technician { color: #00c851; font-weight: 700; }
        .role-employee { color: #ff8800; font-weight: 700; }
        .action-btn { padding: 8px 16px; margin: 2px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; transition: all 0.2s; }
        .btn-assign { background: #007bff; color: white; }
        .btn-assign:hover { background: #0056b3; }
        .btn-done { background: #00c851; color: white; }
        .btn-done:hover { background: #008a3c; }
        .btn-delete { background: #ff4444; color: white; }
        .btn-delete:hover { background: #cc0000; }
        .btn-block { background: #ff8800; color: white; }
        .btn-block:hover { background: #cc6d00; }
        .btn-unblock { background: #00c851; color: white; }
        .btn-unblock:hover { background: #008a3c; }
        .message { padding: 15px; border-radius: 8px; margin: 20px 0; font-weight: 500; }
        .message.success { background: #d4edda; color: #155724; border-left: 5px solid #00c851; }
        .message.error { background: #f8d7da; color: #721c24; border-left: 5px solid #ff4444; }
        .message.info { background: #d1ecf1; color: #0c5460; border-left: 5px solid #17a2b8; }
        .message.warning { background: #fff3cd; color: #856404; border-left: 5px solid #ffc107; }
        .backup-box { background: #f8f9fa; padding: 25px; border-radius: 10px; border: 2px dashed #ccc; margin: 20px 0; }
        textarea.backup-text { font-family: 'Courier New', monospace; font-size: 14px; height: 200px; }
        .user-form, .dept-form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .blocked-user { background: #fff5f5; border-left: 5px solid #ff4444; }
        .blocked-badge { background: #ff4444; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px; margin-left: 10px; }
        .failed-attempts-badge { background: #ff8800; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px; margin-left: 5px; }
        .dept-card { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 15px 0; border-left: 5px solid #ff6b00; }
        .dept-card h4 { margin-top: 0; color: #2c3e50; }
        .dept-stats { display: flex; justify-content: space-between; margin-top: 10px; }
        .dept-stat { background: white; padding: 10px; border-radius: 5px; flex: 1; margin: 0 5px; text-align: center; }
        .system-overview { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .system-feature { background: #f8f9fa; padding: 20px; border-radius: 10px; border: 1px solid #e9ecef; }
        .system-feature h4 { margin-top: 0; color: #ff6b00; }
        .feature-icon { font-size: 24px; margin-bottom: 10px; }
        @media (max-width: 768px) {
            .menu ul { flex-direction: column; }
            .menu a { text-align: left; padding: 15px; }
            .user-form, .dept-form { grid-template-columns: 1fr; }
            .stats { grid-template-columns: 1fr; }
            .system-overview { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>🏬 Wildberries - Система учёта поломок оборудования</h1>
            <div class="user-info">
                Вы вошли как: 
                <span class="role-<?php echo htmlspecialchars($current_user['role'] ?? 'employee'); ?>">
                    <?php echo htmlspecialchars($current_user['name'] ?? 'Пользователь'); ?> 
                </span>
                (<?php echo htmlspecialchars($current_user['role'] ?? 'employee'); ?>, <?php echo htmlspecialchars($current_user['department'] ?? 'Не указан'); ?>)
                | <a href="?logout" style="color:white; text-decoration:underline;">🚪 Выйти</a>
            </div>
        </div>
    </div>
    
    <div class="menu">
        <ul>
            <li><a href="#overview">📋 Обзор системы</a></li>
            <li><a href="#departments">🏢 Отделы</a></li>
            <li><a href="#dashboard">📊 Статистика</a></li>
            <li><a href="#incidents">📋 Заявки</a></li>
            <li><a href="#add">➕ Новая заявка</a></li>
            <li><a href="#users">👥 Пользователи</a></li>
            <li><a href="#blocked">🚫 Блокировки</a></li>
            <li><a href="#backup">💾 Бэкап</a></li>
        </ul>
    </div>
    
    <div class="container">
        <!-- Сообщения -->
        <?php if (isset($success)): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($password_message)): ?>
            <div class="message success"><?php echo $password_message; ?></div>
        <?php endif; ?>
        <?php if (isset($password_error)): ?>
            <div class="message error"><?php echo $password_error; ?></div>
        <?php endif; ?>
        <?php if (isset($user_message)): ?>
            <div class="message success"><?php echo $user_message; ?></div>
        <?php endif; ?>
        <?php if (isset($user_error)): ?>
            <div class="message error"><?php echo $user_error; ?></div>
        <?php endif; ?>
        <?php if (isset($block_message)): ?>
            <div class="message success"><?php echo $block_message; ?></div>
        <?php endif; ?>
        <?php if (isset($block_error)): ?>
            <div class="message error"><?php echo $block_error; ?></div>
        <?php endif; ?>
        <?php if (isset($dept_message)): ?>
            <div class="message success"><?php echo $dept_message; ?></div>
        <?php endif; ?>
        <?php if (isset($dept_error)): ?>
            <div class="message error"><?php echo $dept_error; ?></div>
        <?php endif; ?>
        <?php if (isset($backup_message)): ?>
            <div class="message success"><?php echo $backup_message; ?></div>
        <?php endif; ?>
        <?php if (isset($backup_error)): ?>
            <div class="message error"><?php echo $backup_error; ?></div>
        <?php endif; ?>
        
        <!-- Обзор системы -->
        <div class="card" id="overview">
            <h2>📋 Обзор системы Wildberries</h2>
            
            <div class="system-overview">
                <div class="system-feature">
                    <div class="feature-icon">🎯</div>
                    <h4>Цель системы</h4>
                    <p>Автоматизация учёта поломок оборудования на складах Wildberries для оперативного реагирования и минимизации простоев.</p>
                </div>
                
                <div class="system-feature">
                    <div class="feature-icon">⚙️</div>
                    <h4>Основные функции</h4>
                    <ul>
                        <li>Создание заявок на ремонт</li>
                        <li>Назначение задач техникам</li>
                        <li>Отслеживание статусов</li>
                        <li>Управление пользователями</li>
                        <li>Блокировка аккаунтов</li>
                    </ul>
                </div>
                
                <div class="system-feature">
                    <div class="feature-icon">👥</div>
                    <h4>Роли пользователей</h4>
                    <p><strong>Администратор:</strong> полный доступ<br>
                    <strong>Менеджер:</strong> назначение задач<br>
                    <strong>Техник:</strong> выполнение заявок<br>
                    <strong>Сотрудник:</strong> создание заявок</p>
                </div>
                
                <div class="system-feature">
                    <div class="feature-icon">📊</div>
                    <h4>Статистика системы</h4>
                    <p>• Заявок: <?php echo count($_SESSION['incidents'] ?? []); ?><br>
                    • Пользователей: <?php echo count($users); ?><br>
                    • Отделов: <?php echo count($departments); ?><br>
                    • Заблокировано: <?php echo count($_SESSION['blocked_users']); ?></p>
                </div>
                
                <div class="system-feature">
                    <div class="feature-icon">🛡️</div>
                    <h4>Безопасность</h4>
                    <p>• Автоматическая блокировка после 3 ошибок<br>
                    • Разделение прав доступа по ролям<br>
                    • Смена паролей<br>
                    • Резервное копирование данных</p>
                </div>
                
                <div class="system-feature">
                    <div class="feature-icon">💾</div>
                    <h4>Технические особенности</h4>
                    <p>• Работает на PHP без базы данных<br>
                    • Все данные хранятся в сессии<br>
                    • Поддержка JSON бэкапов<br>
                    • Адаптивный интерфейс</p>
                </div>
            </div>
        </div>
        
        <!-- Список отделов -->
        <div class="card" id="departments">
            <h2>🏢 Структура отделов Wildberries</h2>
            
            <?php if ($current_user['role'] == 'admin'): ?>
                <h3>➕ Добавить новый отдел</h3>
                <form method="POST" class="dept-form">
                    <input type="hidden" name="add_department" value="1">
                    
                    <div>
                        <label><strong>Название отдела:</strong></label>
                        <input type="text" name="new_dept_name" required placeholder="Например: Отдел качества">
                        
                        <label><strong>Описание отдела:</strong></label>
                        <textarea name="new_dept_description" rows="3" placeholder="Чем занимается отдел..."></textarea>
                    </div>
                    
                    <div>
                        <label><strong>Руководитель (логин):</strong></label>
                        <input type="text" name="new_dept_head" placeholder="admin, sidorov, ...">
                        
                        <label><strong>Местоположение:</strong></label>
                        <input type="text" name="new_dept_location" placeholder="Где находится отдел">
                        
                        <button type="submit" style="margin-top: 25px;">➕ Добавить отдел</button>
                    </div>
                </form>
            <?php endif; ?>
            
            <h3>📋 Все отделы компании</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 20px;">
                <?php foreach ($departments as $dept_name => $dept_data): 
                    // Считаем заявки по отделу
                    $dept_incidents = array_filter($_SESSION['incidents'] ?? [], function($incident) use ($dept_name) {
                        return isset($incident['department']) && $incident['department'] == $dept_name;
                    });
                    
                    // Считаем пользователей отдела
                    $dept_users = array_filter($users, function($user) use ($dept_name) {
                        return $user['department'] == $dept_name;
                    });
                    
                    // Получаем данные руководителя
                    $head_name = '';
                    if (!empty($dept_data['head']) && isset($users[$dept_data['head']])) {
                        $head_name = $users[$dept_data['head']]['name'];
                    }
                ?>
                <div class="dept-card">
                    <h4><?php echo htmlspecialchars($dept_name); ?></h4>
                    <p><?php echo htmlspecialchars($dept_data['description']); ?></p>
                    
                    <div class="dept-stats">
                        <div class="dept-stat">
                            <strong><?php echo count($dept_users); ?></strong><br>
                            <small>Сотрудников</small>
                        </div>
                        <div class="dept-stat">
                            <strong><?php echo count($dept_incidents); ?></strong><br>
                            <small>Заявок</small>
                        </div>
                        <div class="dept-stat">
                            <strong><?php echo $dept_data['employees_count'] ?? 0; ?></strong><br>
                            <small>Всего мест</small>
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px; font-size: 14px; color: #666;">
                        <strong>📍 Место:</strong> <?php echo htmlspecialchars($dept_data['location']); ?><br>
                        <?php if ($head_name): ?>
                            <strong>👤 Руководитель:</strong> <?php echo htmlspecialchars($head_name); ?>
                            <?php if (!empty($dept_data['head'])): ?>
                                (<?php echo htmlspecialchars($dept_data['head']); ?>)
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    
                    <div style="margin-top: 10px;">
                        <?php 
                        $high_priority = array_filter($dept_incidents, function($incident) {
                            return isset($incident['priority']) && $incident['priority'] == 'Высокая';
                        });
                        if (count($high_priority) > 0): ?>
                            <span style="color: #ff4444; font-size: 12px;">
                                ⚠️ Высокий приоритет: <?php echo count($high_priority); ?> заявок
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <h3 style="margin-top: 30px;">📊 Распределение заявок по отделам</h3>
            <table>
                <tr>
                    <th>Отдел</th>
                    <th>Всего заявок</th>
                    <th>Новые</th>
                    <th>В работе</th>
                    <th>Выполнено</th>
                    <th>Высокий приоритет</th>
                </tr>
                <?php foreach ($departments as $dept_name => $dept_data): 
                    $dept_incidents = array_filter($_SESSION['incidents'] ?? [], function($incident) use ($dept_name) {
                        return isset($incident['department']) && $incident['department'] == $dept_name;
                    });
                    
                    $new = array_filter($dept_incidents, function($incident) {
                        return isset($incident['status']) && $incident['status'] == 'Новая';
                    });
                    
                    $in_work = array_filter($dept_incidents, function($incident) {
                        return isset($incident['status']) && $incident['status'] == 'В работе';
                    });
                    
                    $done = array_filter($dept_incidents, function($incident) {
                        return isset($incident['status']) && $incident['status'] == 'Выполнено';
                    });
                    
                    $high = array_filter($dept_incidents, function($incident) {
                        return isset($incident['priority']) && $incident['priority'] == 'Высокая';
                    });
                ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($dept_name); ?></strong></td>
                    <td><?php echo count($dept_incidents); ?></td>
                    <td><span class="status-new"><?php echo count($new); ?></span></td>
                    <td><span class="status-inwork"><?php echo count($in_work); ?></span></td>
                    <td><span class="status-done"><?php echo count($done); ?></span></td>
                    <td>
                        <?php if (count($high) > 0): ?>
                            <span style="color: #ff4444;">🔴 <?php echo count($high); ?></span>
                        <?php else: ?>
                            <span style="color: #00c851;">🟢 0</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        <!-- Статистика -->
        <div class="card" id="dashboard">
            <h2>📊 Статистика системы</h2>
            <div class="stats">
                <div class="stat-box">
                    <h3>Всего заявок</h3>
                    <p><?php echo count($_SESSION['incidents'] ?? []); ?></p>
                </div>
                <div class="stat-box">
                    <h3>Активных пользователей</h3>
                    <p><?php echo count($users) - count($_SESSION['blocked_users']); ?></p>
                </div>
                <div class="stat-box">
                    <h3>Отделов</h3>
                    <p><?php echo count($departments); ?></p>
                </div>
                <div class="stat-box">
                    <h3>Высокий приоритет</h3>
                    <p><?php 
                        $high = array_filter($_SESSION['incidents'] ?? [], function($i) {
                            return isset($i['priority']) && $i['priority'] == 'Высокая';
                        });
                        echo count($high);
                    ?></p>
                </div>
            </div>
            
            <h3>📈 Динамика заявок по приоритетам</h3>
            <table>
                <tr>
                    <th>Приоритет</th>
                    <th>Количество</th>
                    <th>Процент</th>
                    <th>Статус</th>
                </tr>
                <?php 
                $priorities = ['Критическая', 'Высокая', 'Средняя', 'Низкая'];
                $total_incidents = count($_SESSION['incidents'] ?? []);
                
                foreach ($priorities as $priority):
                    $count = count(array_filter($_SESSION['incidents'] ?? [], function($i) use ($priority) {
                        return isset($i['priority']) && $i['priority'] == $priority;
                    }));
                    $percent = $total_incidents > 0 ? round(($count / $total_incidents) * 100, 1) : 0;
                    
                    $color = match($priority) {
                        'Критическая' => '#ff4444',
                        'Высокая' => '#ff8800',
                        'Средняя' => '#ffaa00',
                        'Низкая' => '#00c851',
                        default => '#666'
                    };
                ?>
                <tr>
                    <td><strong style="color: <?php echo $color; ?>"><?php echo $priority; ?></strong></td>
                    <td><?php echo $count; ?></td>
                    <td>
                        <div style="background: #e9ecef; height: 10px; border-radius: 5px; margin: 5px 0;">
                            <div style="background: <?php echo $color; ?>; width: <?php echo $percent; ?>%; height: 100%; border-radius: 5px;"></div>
                        </div>
                        <?php echo $percent; ?>%
                    </td>
                    <td>
                        <?php if ($priority == 'Критическая' && $count > 0): ?>
                            <span style="color: #ff4444;">⚠️ Требует внимания!</span>
                        <?php elseif ($priority == 'Высокая' && $count > 5): ?>
                            <span style="color: #ff8800;">⚡ Высокая нагрузка</span>
                        <?php else: ?>
                            <span style="color: #00c851;">✅ Норма</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        <!-- Форма добавления новой заявки -->
        <div class="card" id="add">
            <h2>➕ Новая заявка на ремонт</h2>
            <form method="POST">
                <input type="hidden" name="add_incident" value="1">
                
                <label><strong>Оборудование:</strong></label>
                <select name="equipment" required>
                    <option value="">-- Выберите оборудование --</option>
                    <option value="Сканер штрих-кодов">📷 Сканер штрих-кодов</option>
                    <option value="Принтер этикеток">🖨️ Принтер этикеток</option>
                    <option value="Компьютер оператора">💻 Компьютер оператора</option>
                    <option value="Сервер">🔧 Сервер</option>
                    <option value="Сетевое оборудование">🌐 Сетевое оборудование</option>
                    <option value="Кассовый аппарат">💰 Кассовый аппарат</option>
                    <option value="Конвейерная лента">📦 Конвейерная лента</option>
                </select>
                
                <label><strong>Описание проблемы:</strong></label>
                <textarea name="description" rows="4" required placeholder="Подробно опишите проблему: что сломалось, когда, какие ошибки отображаются..."></textarea>
                
                <label><strong>Приоритет:</strong></label>
                <select name="priority">
                    <option value="Низкая">🟢 Низкая (можно подождать)</option>
                    <option value="Средняя" selected>🟡 Средняя (желательно сегодня)</option>
                    <option value="Высокая">🔴 Высокая (срочно, влияет на работу)</option>
                    <option value="Критическая">⚠️ Критическая (работа остановлена)</option>
                </select>
                
                <button type="submit">📨 Отправить заявку</button>
            </form>
        </div>
        
        <!-- Список заявок -->
        <div class="card" id="incidents">
            <h2>📋 Все заявки на ремонт</h2>
            <table>
                <tr>
                    <th>Номер</th>
                    <th>Оборудование</th>
                    <th>Описание</th>
                    <th>Приоритет</th>
                    <th>Статус</th>
                    <th>Кто создал</th>
                    <th>Назначено</th>
                    <th>Отдел</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
                <?php foreach (array_reverse($_SESSION['incidents'] ?? []) as $incident): 
                    $created_by_user = isset($incident['created_by']) ? ($users[$incident['created_by']] ?? null) : null;
                    $assigned_to_user = isset($incident['assigned_to']) && $incident['assigned_to'] ? ($users[$incident['assigned_to']] ?? null) : null;
                    $priority_class = isset($incident['priority']) ? (strtolower($incident['priority']) == 'высокая' ? 'high' : 
                                     (strtolower($incident['priority']) == 'средняя' ? 'medium' : 'low')) : 'medium';
                ?>
                <tr class="priority-<?php echo $priority_class; ?>">
                    <td><strong><?php echo htmlspecialchars($incident['number'] ?? ''); ?></strong></td>
                    <td><?php echo htmlspecialchars($incident['equipment'] ?? ''); ?></td>
                    <td style="max-width: 250px;"><?php echo htmlspecialchars($incident['description'] ?? ''); ?></td>
                    <td>
                        <?php 
                        if (isset($incident['priority'])) {
                            $priority_icons = [
                                'Высокая' => '🔴',
                                'Критическая' => '⚠️',
                                'Средняя' => '🟡',
                                'Низкая' => '🟢'
                            ];
                            echo ($priority_icons[$incident['priority']] ?? '⚪') . ' ' . $incident['priority'];
                        }
                        ?>
                    </td>
                    <td class="status-<?php echo isset($incident['status']) ? strtolower(str_replace(' ', '', $incident['status'])) : 'new'; ?>">
                        <?php echo htmlspecialchars($incident['status'] ?? 'Новая'); ?>
                    </td>
                    <td>
                        <?php if ($created_by_user): ?>
                            <span class="role-<?php echo htmlspecialchars($created_by_user['role']); ?>">
                                <?php echo htmlspecialchars($created_by_user['name']); ?>
                            </span>
                        <?php elseif (isset($incident['created_by'])): ?>
                            <?php echo htmlspecialchars($incident['created_by']); ?>
                        <?php else: ?>
                            <em>Неизвестно</em>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($assigned_to_user): ?>
                            <span class="role-<?php echo htmlspecialchars($assigned_to_user['role']); ?>">
                                <?php echo htmlspecialchars($assigned_to_user['name']); ?>
                            </span>
                        <?php elseif (isset($incident['assigned_to']) && $incident['assigned_to']): ?>
                            <?php echo htmlspecialchars($incident['assigned_to']); ?>
                        <?php else: ?>
                            <em>Не назначено</em>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (isset($incident['department'])): ?>
                            <span style="color: #007bff;"><?php echo htmlspecialchars($incident['department']); ?></span>
                        <?php else: ?>
                            <em>Не указан</em>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($incident['created'] ?? ''); ?></td>
                    <td>
                        <?php if (($current_user['role'] == 'manager' || $current_user['role'] == 'admin') && (!isset($incident['assigned_to']) || !$incident['assigned_to'])): ?>
                            <button class="action-btn btn-assign" onclick="assignTech('<?php echo htmlspecialchars($incident['number'] ?? ''); ?>')">Назначить</button>
                        <?php endif; ?>
                        
                        <?php if (($current_user['role'] == 'technician' || $current_user['role'] == 'admin') && 
                                 ((isset($incident['assigned_to']) && $incident['assigned_to'] == $_SESSION['user_login']) || $current_user['role'] == 'admin')): ?>
                            <button class="action-btn btn-done" onclick="changeStatus('<?php echo htmlspecialchars($incident['number'] ?? ''); ?>', 'Выполнено')">✅ Выполнено</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            
            <script>
            function assignTech(incidentNum) {
                let tech = prompt("Введите логин техника для назначения (например: petrova):", "petrova");
                if (tech && tech.trim() !== '') {
                    window.location.href = `index.php?assign=${incidentNum}&tech=${tech.trim()}`;
                }
            }
            
            function changeStatus(incidentNum, newStatus) {
                if (confirm(`Изменить статус заявки ${incidentNum} на "${newStatus}"?`)) {
                    window.location.href = `index.php?status_change=${incidentNum}&new_status=${newStatus}`;
                }
            }
            </script>
        </div>
        
        <!-- Управление пользователями -->
        <div class="card" id="users">
            <h2>👥 Управление пользователями</h2>
            
            <?php if ($current_user['role'] == 'admin'): ?>
                <h3>➕ Добавить нового пользователя</h3>
                <form method="POST" class="user-form">
                    <input type="hidden" name="add_user" value="1">
                    
                    <div>
                        <label><strong>Логин:</strong></label>
                        <input type="text" name="new_login" required placeholder="Введите логин">
                        
                        <label><strong>Пароль:</strong></label>
                        <input type="password" name="new_user_password" required placeholder="Введите пароль">
                        
                        <label><strong>ФИО:</strong></label>
                        <input type="text" name="new_name" required placeholder="Полное имя">
                        
                        <label><strong>Отдел:</strong></label>
                        <select name="new_department">
                            <option value="">-- Выберите отдел --</option>
                            <?php foreach ($departments as $dept_name => $dept_data): ?>
                                <option value="<?php echo htmlspecialchars($dept_name); ?>">
                                    <?php echo htmlspecialchars($dept_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label><strong>Роль:</strong></label>
                        <select name="new_role" required>
                            <option value="admin">👑 Администратор</option>
                            <option value="manager">👔 Менеджер</option>
                            <option value="technician">🔧 Техник</option>
                            <option value="employee">👷 Сотрудник</option>
                        </select>
                        
                        <label><strong>Email:</strong></label>
                        <input type="email" name="new_email" placeholder="email@wildberries.ru">
                        
                        <label><strong>Телефон:</strong></label>
                        <input type="text" name="new_phone" placeholder="+7 (999) 123-45-67">
                    </div>
                    
                    <div style="grid-column: span 2;">
                        <button type="submit">➕ Добавить пользователя</button>
                    </div>
                </form>
            <?php endif; ?>
            
            <h3>📋 Список всех пользователей</h3>
            <table>
                <tr>
                    <th>Логин</th>
                    <th>ФИО</th>
                    <th>Роль</th>
                    <th>Отдел</th>
                    <th>Неудачные входы</th>
                    <th>Статус</th>
                    <?php if ($current_user['role'] == 'admin'): ?>
                        <th>Действия</th>
                    <?php endif; ?>
                </tr>
                <?php foreach ($users as $login => $user_data): 
                    $is_blocked = in_array($login, $_SESSION['blocked_users']);
                    $failed_attempts = $user_data['failed_attempts'] ?? 0;
                ?>
                <tr class="<?php echo $is_blocked ? 'blocked-user' : ''; ?>">
                    <td><strong><?php echo htmlspecialchars($login); ?></strong></td>
                    <td><?php echo htmlspecialchars($user_data['name']); ?></td>
                    <td><span class="role-<?php echo htmlspecialchars($user_data['role']); ?>"><?php echo htmlspecialchars($user_data['role']); ?></span></td>
                    <td><?php echo htmlspecialchars($user_data['department']); ?></td>
                    <td>
                        <?php if ($failed_attempts > 0): ?>
                            <span class="failed-attempts-badge"><?php echo $failed_attempts; ?> попыток</span>
                        <?php else: ?>
                            <span style="color: #00c851;">✓ Нет</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($is_blocked): ?>
                            <span class="blocked-badge">🚫 Заблокирован</span>
                        <?php else: ?>
                            <span style="color: #00c851;">✅ Активен</span>
                        <?php endif; ?>
                    </td>
                    <?php if ($current_user['role'] == 'admin'): ?>
                        <td style="white-space: nowrap;">
                            <?php if ($login != $_SESSION['user_login']): ?>
                                <?php if ($is_blocked): ?>
                                    <button class="action-btn btn-unblock" onclick="if(confirm('Разблокировать пользователя <?php echo htmlspecialchars($user_data['name']); ?>?')) window.location.href='index.php?unblock_user=<?php echo htmlspecialchars($login); ?>'">
                                        ✅ Разблокировать
                                    </button>
                                <?php else: ?>
                                    <button class="action-btn btn-block" onclick="if(confirm('Заблокировать пользователя <?php echo htmlspecialchars($user_data['name']); ?>?')) window.location.href='index.php?block_user=<?php echo htmlspecialchars($login); ?>'">
                                        🚫 Заблокировать
                                    </button>
                                <?php endif; ?>
                                <button class="action-btn btn-delete" onclick="if(confirm('Удалить пользователя <?php echo htmlspecialchars($user_data['name']); ?>?')) window.location.href='index.php?delete_user=<?php echo htmlspecialchars($login); ?>'">
                                    ❌ Удалить
                                </button>
                            <?php else: ?>
                                <em>Это вы</em>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        <!-- Управление блокировками -->
        <div class="card" id="blocked">
            <h2>🚫 Управление блокировками пользователей</h2>
            
            <div class="stats">
                <div class="stat-box">
                    <h3>Заблокировано</h3>
                    <p style="font-size: 48px; color: #ff4444;"><?php echo count($_SESSION['blocked_users']); ?></p>
                </div>
                <div class="stat-box">
                    <h3>Активных</h3>
                    <p style="font-size: 48px; color: #00c851;"><?php echo count($users) - count($_SESSION['blocked_users']); ?></p>
                </div>
                <div class="stat-box">
                    <h3>Всего пользователей</h3>
                    <p style="font-size: 48px;"><?php echo count($users); ?></p>
                </div>
            </div>
            
            <?php if (count($_SESSION['blocked_users']) > 0): ?>
                <h3>🚫 Список заблокированных пользователей</h3>
                <table>
                    <tr>
                        <th>Логин</th>
                        <th>ФИО</th>
                        <th>Роль</th>
                        <th>Отдел</th>
                        <th>Неудачные входы</th>
                        <th>Действия</th>
                    </tr>
                    <?php foreach ($_SESSION['blocked_users'] as $blocked_login): 
                        if (isset($users[$blocked_login])):
                            $user_data = $users[$blocked_login];
                            $failed_attempts = $user_data['failed_attempts'] ?? 0;
                    ?>
                    <tr class="blocked-user">
                        <td><strong><?php echo htmlspecialchars($blocked_login); ?></strong></td>
                        <td><?php echo htmlspecialchars($user_data['name']); ?></td>
                        <td><span class="role-<?php echo htmlspecialchars($user_data['role']); ?>"><?php echo htmlspecialchars($user_data['role']); ?></span></td>
                        <td><?php echo htmlspecialchars($user_data['department']); ?></td>
                        <td>
                            <?php if ($failed_attempts > 0): ?>
                                <span class="failed-attempts-badge"><?php echo $failed_attempts; ?> попыток</span>
                            <?php else: ?>
                                <span>Не указано</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($current_user['role'] == 'admin'): ?>
                                <button class="action-btn btn-unblock" onclick="if(confirm('Разблокировать пользователя <?php echo htmlspecialchars($user_data['name']); ?>?')) window.location.href='index.php?unblock_user=<?php echo htmlspecialchars($blocked_login); ?>'">
                                    ✅ Разблокировать
                                </button>
                                <?php if ($blocked_login != $_SESSION['user_login']): ?>
                                    <button class="action-btn btn-delete" onclick="if(confirm('Удалить пользователя <?php echo htmlspecialchars($user_data['name']); ?>?')) window.location.href='index.php?delete_user=<?php echo htmlspecialchars($blocked_login); ?>'">
                                        ❌ Удалить
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; endforeach; ?>
                </table>
            <?php else: ?>
                <div class="message info">
                    ✅ Нет заблокированных пользователей. Все пользователи активны!
                </div>
            <?php endif; ?>
            
            <div class="message warning">
                <strong>📝 Правила блокировки:</strong><br>
                1. После 3 неудачных попыток входа пользователь блокируется автоматически<br>
                2. Администратор может заблокировать/разблокировать пользователей вручную<br>
                3. Заблокированные пользователи не могут войти в систему<br>
                4. Удаление пользователя также снимает блокировку
            </div>
        </div>
        
        <!-- Бэкап данных -->
        <div class="card" id="backup">
            <h2>💾 Управление бэкапами</h2>
            
            <div class="backup-box">
                <h3>📥 Экспорт данных (JSON бэкап)</h3>
                <p>Скопируйте этот JSON для сохранения резервной копии данных:</p>
                <?php $backup_json = makeBackup(); ?>
                <textarea class="backup-text" readonly onclick="this.select()"><?php echo htmlspecialchars($backup_json); ?></textarea>
                <button onclick="document.querySelector('.backup-text').select(); document.execCommand('copy'); alert('✅ JSON скопирован в буфер обмена!')">
                    📋 Копировать JSON
                </button>
                <button onclick="downloadBackup()">💾 Скачать файл .json</button>
                
                <script>
                function downloadBackup() {
                    const data = `<?php echo addslashes($backup_json); ?>`;
                    const blob = new Blob([data], { type: 'application/json' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'wildberries_backup_' + new Date().toISOString().slice(0,10) + '.json';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                }
                </script>
            </div>
            
            <?php if ($current_user['role'] == 'admin'): ?>
                <div class="backup-box">
                    <h3>📤 Восстановление из бэкапа</h3>
                    <p><strong>⚠️ Внимание:</strong> Это заменит всех пользователей и все заявки!</p>
                    <form method="POST">
                        <input type="hidden" name="restore_backup" value="1">
                        <label><strong>Вставьте JSON бэкапа:</strong></label>
                        <textarea class="backup-text" name="backup_json" placeholder='{"users": {...}, "incidents": [...]}' required></textarea>
                        <button type="submit" onclick="return confirm('❌ Вы уверены? Это удалит текущих пользователей и заявки!')">
                            🔄 Восстановить данные
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    // Плавная прокрутка к якорям
    document.querySelectorAll('.menu a').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // Подсветка активного раздела при прокрутке
    window.addEventListener('scroll', function() {
        const sections = document.querySelectorAll('.card');
        const scrollPos = window.scrollY + 100;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                document.querySelectorAll('.menu a').forEach(link => {
                    link.style.background = 'none';
                    if (link.getAttribute('href') === '#' + sectionId) {
                        link.style.background = 'rgba(255,255,255,0.15)';
                    }
                });
            }
        });
    });
    </script>
</body>
</html>