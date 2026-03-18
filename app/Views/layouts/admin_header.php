<?php 
/** @var string $title */
if (!function_exists('__')) { function __($k) { return $k; } } 
?>
<!DOCTYPE html>
<html lang="<?= \Core\Language::current() ?>" dir="<?= \Core\Language::isRtl() ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? __('dashboard')) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --primary-light: rgba(99, 102, 241, 0.1);
            --secondary: #4f46e5;
            --success: #10b981;
            --info: #3b82f6;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --sidebar-width: 270px;
            --header-height: 80px;
            --radius: 16px;
            --glass: rgba(255, 255, 255, 0.7);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            direction: <?= \Core\Language::isRtl() ? 'rtl' : 'ltr' ?>;
        }

        /* Sidebar Modern Design */
        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            position: fixed;
            top: 20px;
            bottom: 20px;
            <?= \Core\Language::isRtl() ? 'right: 20px;' : 'left: 20px;' ?>
            border-radius: var(--radius);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-brand {
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: 800;
        }

        .sidebar-brand i {
            background: var(--primary);
            color: white;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.2rem;
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        }

        .sidebar-nav {
            flex: 1;
            padding: 10px 20px;
            list-style: none;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-muted);
            margin: 20px 10px 10px;
            letter-spacing: 1px;
        }

        .sidebar-nav li {
            margin-bottom: 5px;
        }

        .sidebar-nav a {
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 14px 18px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 600;
            gap: 15px;
        }

        .sidebar-nav a i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav a:hover {
            background: var(--bg-body);
            color: var(--primary);
            transform: translateX(-5px);
        }

        .sidebar-nav a.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        }

        .sidebar-nav a.active i {
            color: white;
        }

        /* Main Content wrapper */
        .main-wrapper {
            flex: 1;
            margin-right: calc(var(--sidebar-width) + 40px);
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        /* Modern Nav Bar */
        .top-navbar {
            height: var(--header-height);
            background: var(--glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: var(--radius);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: sticky;
            top: 20px;
            z-index: 999;
        }

        .search-box {
            background: #f1f5f9;
            padding: 10px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 300px;
        }

        .search-box input {
            background: transparent;
            border: none;
            outline: none;
            width: 100%;
            font-weight: 500;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .action-btn {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: white;
            border: 1px solid #e2e8f0;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .action-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-light);
        }

        .badge {
            position: absolute;
            top: -5px;
            left: -5px;
            background: var(--danger);
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            font-size: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-right: 20px;
            border-right: 1px solid #e2e8f0;
            text-decoration: none;
            cursor: pointer;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(99, 102, 241, 0.2);
        }

        .user-info {
            text-align: right;
        }

        .user-info h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .user-info p {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .logout-link {
            color: var(--danger);
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .logout-link:hover {
            background: #fef2f2;
        }

        /* Content Area Container */
        .content-area {
            flex: 1;
            padding-bottom: 40px;
        }

        /* Flash Messages */
        .flash-msg {
            padding: 18px 25px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            animation: slideIn 0.4s ease-out;
            border: 1px solid transparent;
        }

        .flash-msg.success {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .flash-msg.error {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-cube"></i>
            <span><?= htmlspecialchars($site_name ?? 'PHP Core') ?></span>
        </div>
        
        <ul class="sidebar-nav">
            <?php 
                $uri = $_SERVER['REQUEST_URI'];
                if (!function_exists('isActive')) {
                    function isActive($path, $uri) {
                        return strpos($uri, $path) !== false ? 'active' : '';
                    }
                }
            ?>
            <li class="nav-label">الرئيسية</li>
            <li><a href="<?= BASE_URL ?>/admin/dashboard" class="<?= isActive('/admin/dashboard', $uri) ?>"><i class="fas fa-th-large"></i> لوحة التحكم</a></li>
            
            <li class="nav-label">الإدارة</li>
            <li><a href="<?= BASE_URL ?>/admin/users" class="<?= isActive('/admin/users', $uri) ?>"><i class="fas fa-user-friends"></i> إدارة المستخدمين</a></li>
            <li><a href="<?= BASE_URL ?>/admin/roles" class="<?= isActive('/admin/roles', $uri) ?>"><i class="fas fa-shield-alt"></i> الصلاحيات والأدوار</a></li>
            
            <li class="nav-label">حسابي</li>
            <li><a href="<?= BASE_URL ?>/admin/profile" class="<?= isActive('/admin/profile', $uri) ?>"><i class="fas fa-user-circle"></i> الملف الشخصي</a></li>

            <li class="nav-label"><?= __('system') ?></li>
            <li><a href="<?= BASE_URL ?>/admin/languages" class="<?= isActive('/admin/languages', $uri) ?>"><i class="fas fa-language"></i> مديول اللغات</a></li>
            <li><a href="<?= BASE_URL ?>/admin/logs" class="<?= isActive('/admin/logs', $uri) ?>"><i class="fas fa-list-alt"></i> <?= __('logs') ?></a></li>
            <li><a href="<?= BASE_URL ?>/admin/settings" class="<?= isActive('/admin/settings', $uri) ?>"><i class="fas fa-sliders-h"></i> <?= __('settings') ?></a></li>
            <li><a href="<?= BASE_URL ?>/logout" class="text-danger"><i class="fas fa-power-off"></i> تسجيل الخروج</a></li>
        </ul>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="search-box">
                <i class="fas fa-search text-muted"></i>
                <input type="text" placeholder="<?= __('search') ?>">
            </div>

            <div class="nav-actions">
                <!-- Language Switcher -->
                <div class="action-btn" onclick="location.href='<?= BASE_URL ?>/lang/<?= \Core\Language::current() == 'ar' ? 'en' : 'ar' ?>'">
                    <i class="fas fa-globe"></i>
                    <span style="font-size: 0.7rem; margin-top: 2px;"><?= \Core\Language::current() == 'ar' ? 'EN' : 'AR' ?></span>
                </div>

                <div class="action-btn">
                    <i class="far fa-bell"></i>
                    <span class="badge">٣</span>
                </div>
                
                <div class="action-btn">
                    <i class="far fa-envelope"></i>
                </div>

                <a href="<?= BASE_URL ?>/admin/profile" class="user-profile">
                    <div class="user-info">
                        <h4><?= htmlspecialchars($_SESSION['user_name'] ?? 'زائر') ?></h4>
                        <p><?= htmlspecialchars($_SESSION['user_role_name'] ?? 'مستخدم') ?></p>
                    </div>
                    <div class="user-avatar" style="overflow: hidden;">
                        <?php if(!empty($_SESSION['user_avatar'])): ?>
                            <img src="<?= BASE_URL . '/uploads/avatars/' . $_SESSION['user_avatar'] ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <?= mb_substr($_SESSION['user_name'] ?? 'U', 0, 1) ?>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
        </nav>

        <!-- Content Area -->
        <main class="content-area">
            <?php if ($msg = \Core\Session::flash('success')): ?>
                <div class="flash-msg success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <?php if ($msg = \Core\Session::flash('error')): ?>
                <div class="flash-msg error">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>
