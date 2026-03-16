<style>
    .welcome-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        border-left: 5px solid var(--primary);
        animation: slideUp 0.5s ease;
    }

    .welcome-text h1 {
        color: var(--text-color);
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .welcome-text p {
        color: var(--muted-text);
        font-size: 1.1rem;
    }

    .welcome-image img {
        width: 150px;
        opacity: 0.8;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    .stat-card {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: 0.3s;
        animation: fadeIn 0.8s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-icon.primary { background: rgba(67, 97, 238, 0.1); color: var(--primary); }
    .stat-icon.success { background: rgba(76, 201, 240, 0.1); color: var(--success); }
    .stat-icon.warning { background: rgba(247, 37, 133, 0.1); color: var(--warning); }
    .stat-icon.info { background: rgba(72, 149, 239, 0.1); color: var(--info); }

    .stat-info .stat-title {
        color: var(--muted-text);
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .stat-info .stat-value {
        color: var(--text-color);
        font-size: 1.8rem;
        font-weight: 800;
    }

    @keyframes slideUp {
        0% { transform: translateY(20px); opacity: 0; }
        100% { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeIn {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }
</style>

<div class="welcome-card">
    <div class="welcome-text">
        <h1>مرحباً بعودتك، <?= htmlspecialchars($user['name'] ?? 'أيها المدير') ?>! 👋</h1>
        <p>هذه هي لوحة تحكم إطار العمل الجديد الخاص بك. نظيفة، أنيقة، وجاهزة للانطلاق.</p>
    </div>
    <div class="welcome-image">
        <i class="fas fa-rocket fa-5x" style="color: var(--primary);"></i>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <div class="stat-title">إجمالي المستخدمين</div>
            <div class="stat-value">١،٢٥٤</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-box-open"></i>
        </div>
        <div class="stat-info">
            <div class="stat-title">منتجات نشطة</div>
            <div class="stat-value">٣٤٢</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-bell"></i>
        </div>
        <div class="stat-info">
            <div class="stat-title">الإشعارات الجديدة</div>
            <div class="stat-value">١٢</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <div class="stat-title">أرباح اليوم</div>
            <div class="stat-value">$١،٤٥٠</div>
        </div>
    </div>
</div>
