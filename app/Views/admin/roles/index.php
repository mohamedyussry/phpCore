<style>
    .card {
        background: white;
        border-radius: var(--radius);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .card-header {
        padding: 25px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .table-container { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; padding: 15px 25px; text-align: right; color: var(--text-muted); font-size: 0.85rem; }
    td { padding: 20px 25px; border-bottom: 1px solid #f1f5f9; color: var(--text-main); }

    .role-tag {
        background: var(--primary-light);
        color: var(--primary);
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .actions { display: flex; gap: 10px; }
    .action-icon {
        width: 35px; height: 35px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #e2e8f0; transition: 0.3s; text-decoration: none;
    }
    .btn-edit { color: var(--info); }
    .btn-delete { color: var(--danger); }
</style>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <h1>إدارة الأدوار والصلاحيات 🔐</h1>
    <p>قم بتحديد ما يمكن للموظفين والمديرين فعله في النظام.</p>
</div>

<div class="card">
    <div class="card-header">
        <h3>الأدوار الحالية</h3>
        <a href="<?= BASE_URL ?>/admin/roles/create" class="btn-primary">
            <i class="fas fa-plus"></i> إضافة دور جديد
        </a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>اسم الدور</th>
                    <th>الاسم البرمجي</th>
                    <th>الوصف</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role): ?>
                <tr>
                    <td><span class="role-tag"><?= htmlspecialchars($role['display_name']) ?></span></td>
                    <td><code><?= htmlspecialchars($role['name']) ?></code></td>
                    <td><?= htmlspecialchars($role['description']) ?></td>
                    <td class="actions">
                        <a href="<?= BASE_URL ?>/admin/roles/edit/<?= $role['id'] ?>" class="action-icon btn-edit">
                            <i class="fas fa-user-lock"></i>
                        </a>
                        <?php if ($role['name'] !== 'admin'): ?>
                        <a href="<?= BASE_URL ?>/admin/roles/delete/<?= $role['id'] ?>" class="action-icon btn-delete" onclick="return confirm('هل أنت متأكد؟ سيؤثر هذا على المستخدمين المرتبطين بهذا الدور.')">
                            <i class="fas fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
