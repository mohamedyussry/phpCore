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
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border-radius: var(--radius);
        padding: 40px;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .form-info-card::before {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -50px;
        left: -50px;
    }

    .form-info-card h2 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 20px;
        position: relative;
    }

    .form-info-card p {
        font-size: 1.1rem;
        opacity: 0.9;
        line-height: 1.8;
    }

    .form-card {
        background: white;
        padding: 40px;
        border-radius: var(--radius);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .full-width { grid-column: span 2; }

    .input-wrapper {
        position: relative;
        margin-bottom: 5px;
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
        transition: 0.3s;
    }

    .form-control {
        width: 100%;
        padding: 14px 45px 14px 15px;
        border-radius: 12px;
        border: 2px solid #f1f5f9;
        outline: none;
        transition: all 0.3s ease;
        font-family: inherit;
        background: #f8fafc;
        font-weight: 600;
        color: var(--text-main);
    }

    .form-control:focus {
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px var(--primary-light);
    }

    .form-control:focus + i {
        color: var(--primary);
    }

    .role-select-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-top: 10px;
    }

    .role-option {
        position: relative;
    }

    .role-option input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    .role-label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .role-option input:checked + .role-label {
        border-color: var(--primary);
        background: var(--primary-light);
        color: var(--primary);
    }

    .btn-submit {
        background: var(--primary);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1.1rem;
        cursor: pointer;
        width: 100%;
        transition: 0.3s;
        margin-top: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }

    .btn-submit:hover {
        background: var(--secondary);
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(99, 102, 241, 0.3);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 850px) {
        .form-container { grid-template-columns: 1fr; }
        .form-info-card { display: none; }
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
    }
</style>

<div class="form-container">
    <div class="form-info-card">
        <h2>عضو جديد ✨</h2>
        <p>قم بإضافة مستخدم جديد إلى فريق العمل، تأكد من اختيار الصلاحيات المناسبة لضمان سير العمل بشكل صحيح وآمن.</p>
        <div style="margin-top: 40px;">
            <i class="fas fa-user-plus fa-4x opacity-20"></i>
        </div>
    </div>

    <div class="form-card">
        <form action="<?= BASE_URL ?>/admin/users/store" method="POST">
            <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">
            
            <div class="form-grid">
                <div class="input-wrapper full-width">
                    <label>الاسم بالكامل</label>
                    <input type="text" name="name" class="form-control" placeholder="مثلاً: محمد علي" required>
                    <i class="fas fa-id-card"></i>
                </div>

                <div class="input-wrapper full-width">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    <i class="fas fa-envelope"></i>
                </div>

                <div class="input-wrapper full-width">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    <i class="fas fa-lock"></i>
                </div>

                <div class="input-wrapper full-width">
                    <label>اختيار الصلاحية</label>
                    <div class="role-select-grid">
                        <?php foreach ($roles as $role): ?>
                        <label class="role-option">
                            <input type="radio" name="role_id" value="<?= $role['id'] ?>" <?= $role['name'] == 'user' ? 'checked' : '' ?>>
                            <span class="role-label"><i class="fas fa-user-tag"></i> <?= $role['display_name'] ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <span>إنشاء الحساب الآن</span>
                <i class="fas fa-arrow-left"></i>
            </button>
        </form>
    </div>
</div>
