<style>
    .profile-container {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 30px;
        animation: fadeIn 0.4s ease;
    }

    .profile-card {
        background: white;
        padding: 40px;
        border-radius: var(--radius);
        border: 1px solid #f1f5f9;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }

    .avatar-wrapper {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto 30px;
    }

    .avatar-preview {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--primary-light);
        background: #f8fafc;
    }

    .change-avatar-btn {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 40px;
        height: 40px;
        background: var(--primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 3px solid white;
        transition: 0.3s;
    }

    .change-avatar-btn:hover { background: var(--secondary); transform: scale(1.1); }

    .user-info h2 { font-size: 1.4rem; font-weight: 800; margin-bottom: 5px; color: var(--text-main); }
    .user-info p { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px; }

    .role-badge {
        display: inline-block;
        padding: 6px 15px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .form-section {
        background: white;
        padding: 40px;
        border-radius: var(--radius);
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }

    .section-title { font-size: 1.2rem; font-weight: 800; margin-bottom: 30px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .form-group { margin-bottom: 25px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-main); font-size: 0.9rem; }
    .form-control { width: 100%; padding: 12px; border-radius: 10px; border: 2px solid #f1f5f9; background: #f8fafc; font-weight: 600; outline: none; transition: 0.3s; }
    .form-control:focus { border-color: var(--primary); background: white; }

    .btn-update { background: var(--primary); color: white; border: none; padding: 12px 30px; border-radius: 10px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; transition: 0.3s; }
    .btn-update:hover { transform: translateY(-2px); box-shadow: 0 10px 15px rgba(99, 102, 241, 0.2); }

    #avatar-input { display: none; }
</style>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <h1>إدارة الملف الشخصي 👋</h1>
    <p>مرحباً <?= htmlspecialchars($user['name']) ?>، يمكنك هنا تحديث بياناتك الشخصية وكلمة المرور.</p>
</div>

<div class="profile-container">
    <div class="profile-card">
        <form id="avatar-form" action="<?= BASE_URL ?>/admin/profile/update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">
            <input type="hidden" name="name" value="<?= htmlspecialchars($user['name']) ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($user['email']) ?>">
            
            <div class="avatar-wrapper">
                <img id="preview" src="<?= $user['avatar'] ? BASE_URL . '/uploads/avatars/' . $user['avatar'] : 'https://ui-avatars.com/api/?name='.urlencode($user['name']).'&background=6366f1&color=fff&size=150' ?>" class="avatar-preview">
                <label for="avatar-input" class="change-avatar-btn">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" name="avatar" id="avatar-input" onchange="submitAvatar()">
            </div>
        </form>

        <div class="user-info">
            <h2><?= htmlspecialchars($user['name']) ?></h2>
            <p><?= htmlspecialchars($user['email']) ?></p>
            <span class="role-badge"><?= htmlspecialchars($user['role'] ?? 'مستخدم') ?></span>
        </div>
    </div>

    <div class="form-section">
        <form action="<?= BASE_URL ?>/admin/profile/update" method="POST">
            <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">
            <div class="section-title"><i class="fas fa-user-edit"></i> البيانات الأساسية</div>
            <div class="form-row">
                <div class="form-group">
                    <label>الاسم الكامل</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
            </div>
            <button type="submit" class="btn-update"><i class="fas fa-save"></i> حفظ البيانات</button>
        </form>

        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #f1f5f9;">

        <form action="<?= BASE_URL ?>/admin/profile/update-password" method="POST">
            <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">
            <div class="section-title"><i class="fas fa-lock"></i> تغيير كلمة المرور</div>
            <div class="form-group">
                <label>كلمة المرور الحالية</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>كلمة المرور الجديدة</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>تأكيد كلمة المرور</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn-update" style="background-color: var(--secondary);"><i class="fas fa-key"></i> تحديث كلمة المرور</button>
        </form>
    </div>
</div>

<script>
    function submitAvatar() {
        // Preview Image
        const file = document.getElementById('avatar-input').files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                // Automatically submit the avatar form for convenience
                document.getElementById('avatar-form').submit();
            }
            reader.readAsDataURL(file);
        }
    }
</script>
