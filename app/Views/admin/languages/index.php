<style>
    .card { background: white; border-radius: var(--radius); border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    .card-header { padding: 25px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .card-body { padding: 25px; }

    .btn-add { background: var(--primary); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; }
    .btn-add:hover { background: var(--secondary); transform: translateY(-2px); }

    table { width: 100%; border-collapse: collapse; }
    th { text-align: right; padding: 15px; color: var(--text-muted); border-bottom: 1px solid #f1f5f9; }
    td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-weight: 600; }

    .badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; }
    .badge-rtl { background: #fef2f2; color: #ef4444; }
    .badge-ltr { background: #eff6ff; color: #3b82f6; }
    .badge-default { background: #ecfdf5; color: #10b981; }

    .action-links { display: flex; gap: 10px; }
    .action-link { padding: 8px; border-radius: 8px; color: var(--text-muted); transition: 0.3s; }
    .action-link:hover { background: #f8fafc; color: var(--primary); }
    .action-link.delete:hover { border-color: var(--danger); color: var(--danger); background: #fef2f2; }
</style>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <h1>إدارة اللغات 🌍</h1>
    <p>تحكم في لغات النظام، الاتجاه (RTL/LTR)، والترجمات من مكان واحد.</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 style="margin: 0;">قائمة اللغات</h3>
        <a href="<?= BASE_URL ?>/admin/languages/create" class="btn-add"><i class="fas fa-plus"></i> إضافة لغة</a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الكود</th>
                        <th>الاتجاه</th>
                        <th>الافتراضية</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($languages as $lang): ?>
                    <tr>
                        <td><?= htmlspecialchars($lang['name']) ?></td>
                        <td><code style="background: #f1f5f9; padding: 3px 6px; border-radius: 4px;"><?= htmlspecialchars($lang['code']) ?></code></td>
                        <td>
                            <span class="badge badge-<?= $lang['direction'] ?>">
                                <?= $lang['direction'] == 'rtl' ? 'Right to Left' : 'Left to Right' ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($lang['is_default']): ?>
                                <span class="badge badge-default">افتراضية ✅</span>
                            <?php else: ?>
                                <span style="color: grey;">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="color: <?= $lang['status'] ? 'var(--success)' : 'var(--danger)' ?>;">
                                ● <?= $lang['status'] ? 'نشط' : 'معطل' ?>
                            </span>
                        </td>
                        <td class="action-links">
                            <a href="<?= BASE_URL ?>/admin/languages/translations/<?= $lang['id'] ?>" class="action-link" title="تعديل الترجمات">
                                <i class="fas fa-language"></i> الترجمة
                            </a>
                            <a href="<?= BASE_URL ?>/admin/languages/edit/<?= $lang['id'] ?>" class="action-link" title="تعديل"><i class="fas fa-edit"></i></a>
                            <?php if (!$lang['is_default']): ?>
                            <a href="<?= BASE_URL ?>/admin/languages/delete/<?= $lang['id'] ?>" class="action-link delete" onclick="return confirm('هل أنت متأكد من حذف اللغة وكل ترجماتها؟')" title="حذف">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
