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

    .card-header h3 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--text-main);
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
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: var(--secondary);
        transform: translateY(-2px);
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f8fafc;
        padding: 15px 25px;
        text-align: right;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 20px 25px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-main);
        font-weight: 500;
    }

    .role-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .role-admin { background: #fee2e2; color: #ef4444; }
    .role-user { background: #f1f5f9; color: #64748b; }
    .role-marketer { background: #e0e7ff; color: #6366f1; }
    .role-supplier { background: #dcfce7; color: #10b981; }

    .actions {
        display: flex;
        gap: 10px;
    }

    .btn-edit { color: var(--info); }
    .btn-delete { color: var(--danger); }
    
    .action-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        transition: 0.3s;
        text-decoration: none;
    }

    .action-icon:hover {
        background: var(--bg-body);
        border-color: currentColor;
    }
</style>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <h1>المستخدمين 👥</h1>
    <p>إدارة جميع المستخدمين والصلاحيات في النظام.</p>
</div>

<div class="card">
    <div class="card-header">
        <h3>قائمة المستخدمين</h3>
        <a href="<?= BASE_URL ?>/admin/users/create" class="btn-primary">
            <i class="fas fa-plus"></i> إضافة مستخدم
        </a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الدور</th>
                    <th>تاريخ الإنشاء</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td>
                        <span class="role-badge role-<?= $user['role'] ?>">
                            <?= match($user['role']) {
                                'admin' => 'مدير',
                                'user' => 'مستخدم',
                                'marketer' => 'مسوق',
                                'supplier' => 'مورد',
                                default => $user['role']
                            } ?>
                        </span>
                    </td>
                    <td><?= date('Y/m/d', strtotime($user['created_at'])) ?></td>
                    <td class="actions">
                        <a href="<?= BASE_URL ?>/admin/users/edit/<?= $user['id'] ?>" class="action-icon btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php if ($user['email'] !== 'admin@admin.com'): ?>
                        <a href="<?= BASE_URL ?>/admin/users/delete/<?= $user['id'] ?>" class="action-icon btn-delete" onclick="return confirm('هل أنت متأكد من الحذف؟')">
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
