<style>
    .logs-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .tabs {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
    }

    .tab-btn {
        padding: 12px 25px;
        background: white;
        border-radius: 12px;
        border: 1px solid #f1f5f9;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        color: var(--text-muted);
    }

    .tab-btn:hover { background: #f8fafc; }
    .tab-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        box-shadow: 0 5px 15px rgba(99, 102, 241, 0.2);
    }

    .logs-table-container {
        display: none;
        background: white;
        border-radius: var(--radius);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        animation: fadeIn 0.3s ease;
    }

    .logs-table-container.active { display: block; }

    .table-responsive { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; padding: 15px 20px; text-align: right; color: var(--text-muted); font-size: 0.85rem; }
    td { padding: 15px 20px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }

    .action-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.75rem;
    }
    .badge-create { background: #ecfdf5; color: #10b981; }
    .badge-update { background: #eff6ff; color: #3b82f6; }
    .badge-delete { background: #fef2f2; color: #ef4444; }
    .badge-auth { background: #f5f3ff; color: #8b5cf6; }

    /* Error Logs Styles */
    .error-list { padding: 20px; max-height: 600px; overflow-y: auto; }
    .error-item {
        background: #f8fafc;
        border-left: 4px solid var(--danger);
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-family: 'Courier New', monospace;
        font-size: 0.85rem;
        direction: ltr; /* Error logs usually contain EN code */
        white-space: pre-wrap;
        word-break: break-all;
    }

    .btn-clear {
        padding: 10px 20px;
        background: var(--danger);
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>

<div class="logs-header">
    <div class="title-group">
        <h1>سجلات النظام 🔍</h1>
        <p>تتبع كل ما يحدث في نظامك بدقة، من نشاطات المستخدمين إلى أخطاء الخادم.</p>
    </div>
</div>

<div class="tabs">
    <button class="tab-btn active" onclick="showLogsTab('activity', this)">
        <i class="fas fa-history"></i> نشاطات المستخدمين
    </button>
    <button class="tab-btn" onclick="showLogsTab('errors', this)">
        <i class="fas fa-exclamation-triangle"></i> سجل الأخطاء (PHP)
    </button>
</div>

<!-- Activity Logs Tab -->
<div id="activity-tab" class="logs-table-container active">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>المستخدم</th>
                    <th>النشاط</th>
                    <th>التفاصيل</th>
                    <th>القسم</th>
                    <th>IP</th>
                    <th>التوقيت</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activities as $log): 
                    $badgeClass = '';
                    if (strpos($log['action'], 'إضافة') !== false) $badgeClass = 'badge-create';
                    elseif (strpos($log['action'], 'تعديل') !== false) $badgeClass = 'badge-update';
                    elseif (strpos($log['action'], 'حذف') !== false) $badgeClass = 'badge-delete';
                    else $badgeClass = 'badge-auth';
                ?>
                <tr>
                    <td style="font-weight: 700; color: var(--primary);">
                        <?= $log['user_name'] ? htmlspecialchars($log['user_name']) : 'نظام' ?>
                    </td>
                    <td>
                        <span class="action-badge <?= $badgeClass ?>"><?= htmlspecialchars($log['action']) ?></span>
                    </td>
                    <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <?= htmlspecialchars($log['description']) ?>
                    </td>
                    <td><?= htmlspecialchars($log['module'] ?? 'عام') ?></td>
                    <td style="color: var(--text-muted); font-size: 0.8rem;"><?= htmlspecialchars($log['ip_address']) ?></td>
                    <td style="font-size: 0.8rem; color: var(--text-muted);"><?= date('Y/m/d H:i', strtotime($log['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Error Logs Tab -->
<div id="errors-tab" class="logs-table-container">
    <div style="background: #f8fafc; padding: 15px 25px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
        <span style="font-weight: 700;"><i class="fas fa-file-alt"></i> سجل الأخطاء الأخير (error.log)</span>
        <a href="<?= BASE_URL ?>/admin/logs/clear-errors" class="btn-clear" onclick="return confirm('هل تريد مسح سجل الأخطاء بالكامل؟')">
            <i class="fas fa-trash-alt"></i> مسح السجل
        </a>
    </div>
    <div class="error-list">
        <?php if (empty($errorLogs)): ?>
            <div style="text-align: center; padding: 50px; color: var(--text-muted);">
                <i class="fas fa-check-circle" style="font-size: 3rem; color: var(--success); margin-bottom: 15px;"></i>
                <p>لا توجد أخطاء مسجلة حالياً، النظام يعمل بكفاءة!</p>
            </div>
        <?php else: ?>
            <?php foreach ($errorLogs as $line): ?>
                <div class="error-item"><?= htmlspecialchars($line) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    function showLogsTab(tab, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('.logs-table-container').forEach(c => c.classList.remove('active'));
        document.getElementById(tab + '-tab').classList.add('active');
    }
</script>
