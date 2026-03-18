<style>
    .form-container {
        max-width: 900px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 30px;
        animation: fadeIn 0.6s ease-out;
    }

    .form-info-card {
        background: linear-gradient(135deg, var(--info) 0%, var(--primary) 100%);
        border-radius: var(--radius);
        padding: 40px;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .form-info-card h2 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .form-card {
        background: white;
        padding: 40px;
        border-radius: var(--radius);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
    }

    .input-wrapper {
        position: relative;
        margin-bottom: 20px;
    }

    .input-wrapper label {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
        color: var(--text-main);
        font-size: 0.9rem;
    }

    .input-wrapper i {
        position: absolute;
        top: 42px;
        right: 15px;
        color: var(--text-muted);
    }

    .form-control {
        width: 100%;
        padding: 14px 45px 14px 15px;
        border-radius: 12px;
        border: 2px solid #f1f5f9;
        outline: none;
        transition: 0.3s;
        background: #f8fafc;
        font-weight: 600;
    }

    .form-control:focus {
        border-color: var(--info);
        background: white;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .role-select-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .role-option input { position: absolute; opacity: 0; }

    .role-label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        transition: 0.3s;
    }

    .role-option input:checked + .role-label {
        border-color: var(--info);
        background: rgba(59, 130, 246, 0.1);
        color: var(--info);
    }

    .btn-submit {
        background: var(--info);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 12px;
        font-weight: 800;
        cursor: pointer;
        width: 100%;
        transition: 0.3s;
        margin-top: 20px;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
    }

    .help-text {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 5px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 850px) {
        .form-container { grid-template-columns: 1fr; }
        .form-info-card { display: none; }
    }
</style>

<div class="form-container">
    <div class="form-info-card">
        <h2>تعديل بيانات ✏️</h2>
        <p>أنت الآن تقوم بتحديث بيانات الحساب الخاص بـ <strong><?= htmlspecialchars($user['name']) ?></strong>. تأكد من دقة البيانات المدخلة.</p>
    </div>

    <div class="form-card">
        <form action="<?= BASE_URL ?>/admin/users/update/<?= $user['id'] ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">
            
            <div class="input-wrapper">
                <label>الاسم بالكامل</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                <i class="fas fa-id-card"></i>
            </div>

            <div class="input-wrapper">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                <i class="fas fa-envelope"></i>
            </div>

            <div class="input-wrapper">
                <label>كلمة المرور الجديدة</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
                <i class="fas fa-lock"></i>
                <p class="help-text">اترك الحقل فارغاً إذا كنت لا تريد تغيير كلمة المرور.</p>
            </div>

            <div class="input-wrapper">
                <label>تعديل الصلاحية</label>
                <div class="role-select-grid">
                    <?php foreach ($roles as $role): ?>
                    <label class="role-option">
                        <input type="radio" name="role_id" value="<?= $role['id'] ?>" <?= $user['role_id'] == $role['id'] ? 'checked' : '' ?>>
                        <span class="role-label"><i class="fas fa-user-tag"></i> <?= $role['display_name'] ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="btn-submit">حفظ التغييرات</button>
        </form>
    </div>
</div>
