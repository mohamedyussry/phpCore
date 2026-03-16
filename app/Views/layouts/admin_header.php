<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'لوحة التحكم') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --info: #4895ef;
            --warning: #f72585;
            --danger: #b5179e;
            --light: #f8f9fa;
            --dark: #212529;
            --sidebar-width: 250px;
            --header-height: 70px;
            --body-bg: #f4f7fe;
            --card-bg: #ffffff;
            --text-color: #2b3674;
            --muted-text: #a3aed1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', sans-serif;
        }

        body {
            background-color: var(--body-bg);
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            position: fixed;
            top: 0;
            right: 0;
            height: 100vh;
            z-index: 1000;
            color: white;
            box-shadow: -5px 0 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            padding: 10px 20px;
        }

        .sidebar-menu a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(-5px);
        }

        .sidebar-menu i {
            margin-left: 15px;
            width: 20px;
            text-align: center;
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-right: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }

        /* Header */
        .header {
            height: var(--header-height);
            background-color: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .header-title h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-user .info {
            text-align: left;
        }

        .header-user .info span {
            display: block;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .header-user .info small {
            color: var(--muted-text);
            font-size: 0.8rem;
        }

        .logout-btn {
            background: var(--light);
            color: var(--danger);
            border: none;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .logout-btn:hover {
            background: rgba(181, 23, 158, 0.1);
        }

        /* Content Area Container */
        .content-area {
            padding: 30px;
            flex: 1;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            لوحة الإدارة
        </div>
        <ul class="sidebar-menu">
            <li><a href="/admin/dashboard" class="active"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="#"><i class="fas fa-users"></i> المستخدمين</a></li>
            <li><a href="#"><i class="fas fa-box"></i> المنتجات</a></li>
            <li><a href="#"><i class="fas fa-chart-line"></i> الإحصائيات</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> الإعدادات</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Header -->
        <header class="header">
            <div class="header-title">
                <h2><?= htmlspecialchars($title ?? 'لوحة التحكم') ?></h2>
            </div>
            <div class="header-user">
                <div class="info">
                    <span><?= htmlspecialchars($_SESSION['user_name'] ?? 'مدير النظام') ?></span>
                    <small>مسؤول النظام</small>
                </div>
                <a href="/logout" class="logout-btn"><i class="fas fa-sign-out-alt"></i> خروج</a>
            </div>
        </header>

        <!-- Dynamic Content injected here -->
        <div class="content-area">
