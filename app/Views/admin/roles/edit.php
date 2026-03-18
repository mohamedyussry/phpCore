<style>
    .form-container { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
    .form-card { background: white; padding: 30px; border-radius: var(--radius); border: 1px solid #f1f5f9; }
    
    .permissions-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .module-group { background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #f1f5f9; }
    .module-title { font-weight: 800; color: var(--info); margin-bottom: 15px; border-bottom: 2px solid #e2e8f0; padding-bottom: 5px; text-transform: uppercase; font-size: 0.8rem; }
    
    .perm-item { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; cursor: pointer; padding: 8px; border-radius: 8px; transition: 0.2s; }
    .perm-item:hover { background: white; }
    .perm-item input { width: 18px; height: 18px; cursor: pointer; }
    .perm-info { display: flex; flex-direction: column; }
    .perm-name { font-weight: 700; font-size: 0.9rem; }
    
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 700; }
    .form-control { width: 100%; padding: 12px; border-radius: 10px; border: 2px solid #f1f5f9; outline: none; transition: 0.3s; }
    .form-control:focus { border-color: var(--info); }

    .btn-submit { background: var(--info); color: white; border: none; padding: 15px; border-radius: 12px; font-weight: 800; cursor: pointer; width: 100%; margin-top: 20px; }
</style>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <h1>تعديل الصلاحيات: <?= htmlspecialchars($role['display_name']) ?> 🔐</h1>
</div>

<form action="<?= BASE_URL ?>/admin/roles/update/<?= $role['id'] ?>" method="POST">
    <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">
    <div class="form-container">
        <div class="form-card">
            <h3>البيانات الأساسية</h3>
            <div class="form-group">
                <label>اسم الدور (بالعربية)</label>
                <input type="text" name="display_name" class="form-control" value="<?= htmlspecialchars($role['display_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>الاسم البرمجي (لا يمكن تغييره)</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($role['name']) ?>" disabled>
            </div>
            <div class="form-group">
                <label>الوصف</label>
                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($role['description']) ?></textarea>
            </div>
            <button type="submit" class="btn-submit">تحديث الدور وصلاحياته</button>
        </div>

        <div class="form-card">
            <h3>تحديد الصلاحيات</h3>
            <div class="permissions-grid">
                <?php foreach ($allPermissions as $module => $items): ?>
                <div class="module-group">
                    <div class="module-title"><?= strtoupper($module) ?></div>
                    <?php foreach ($items as $perm): ?>
                    <label class="perm-item">
                        <input type="checkbox" name="permissions[]" value="<?= $perm['id'] ?>" <?= in_array($perm['id'], $currentPermissionIds) ? 'checked' : '' ?>>
                        <div class="perm-info">
                            <span class="perm-name"><?= $perm['display_name'] ?></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</form>
