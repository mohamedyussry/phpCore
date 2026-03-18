<style>
    .dashboard-header {
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 5px;
    }

    .dashboard-header p {
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Grid Layout */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-bottom: 30px;
    }

    @media (max-width: 1200px) {
        .dashboard-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 600px) {
        .dashboard-grid { grid-template-columns: 1fr; }
    }

    /* Modern Stats Card */
    .stat-card {
        background: white;
        padding: 25px;
        border-radius: var(--radius);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        border: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        gap: 15px;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .stat-header .trend {
        font-size: 0.8rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .trend.up { background: #ecfdf5; color: #10b981; }
    .trend.down { background: #fef2f2; color: #ef4444; }

    .stat-content .value {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--text-main);
        display: block;
    }

    .stat-content .label {
        font-size: 0.9rem;
        color: var(--text-muted);
        font-weight: 600;
    }

    /* Colors */
    .bg-indigo { background: rgba(99, 102, 241, 0.1); color: #6366f1; }
    .bg-emerald { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .bg-amber { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .bg-rose { background: rgba(244, 63, 94, 0.1); color: #f43f5e; }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        padding: 40px;
        border-radius: var(--radius);
        color: white;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .welcome-banner h2 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .welcome-banner p {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 500px;
    }

    .btn-white {
        background: white;
        color: var(--primary);
        padding: 12px 25px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        margin-top: 20px;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-white:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
</style>

<div class="dashboard-header">
    <h1>مرحباً بك في لوحة القيادة 🚀</h1>
    <p>إليك ملخص سريع لإحصائيات المستخدمين اليوم.</p>
</div>

<div class="welcome-banner">
    <div>
        <h2>أهلاً، <?= htmlspecialchars($user['name'] ?? 'المدير') ?>!</h2>
        <p>يمكنك الآن إدارة جميع المستخدمين، إضافة أعضاء جدد، وتعديل صلاحياتهم من مكان واحد بكل سهولة.</p>
        <a href="<?= BASE_URL ?>/admin/users" class="btn-white">إدارة المستخدمين الآن</a>
    </div>
    <div class="d-none d-md-block">
        <i class="fas fa-users-cog fa-5x opacity-50"></i>
    </div>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon-box bg-indigo">
                <i class="fas fa-users"></i>
            </div>
            <span class="trend up"><i class="fas fa-arrow-up"></i> نشط</span>
        </div>
        <div class="stat-content">
            <span class="value">١,٢٤٠</span>
            <span class="label">إجمالي المستخدمين</span>
        </div>
    </div>
</div>
