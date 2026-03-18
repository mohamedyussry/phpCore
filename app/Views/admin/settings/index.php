<style>
    .settings-layout {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 30px;
        animation: fadeIn 0.4s ease;
    }

    /* Tabs / Side Menu */
    .settings-nav {
        background: white;
        padding: 20px;
        border-radius: var(--radius);
        border: 1px solid #f1f5f9;
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        border-radius: 10px;
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    .nav-item:hover {
        background: #f8fafc;
        color: var(--primary);
    }

    .nav-item.active {
        background: var(--primary-light);
        color: var(--primary);
    }

    /* content area */
    .settings-content {
        background: white;
        padding: 40px;
        border-radius: var(--radius);
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }

    .group-section {
        display: none;
    }

    .group-section.active {
        display: block;
        animation: slideIn 0.3s ease;
    }

    .group-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 30px;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
        color: var(--text-main);
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 14px;
        border-radius: 12px;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        font-weight: 600;
        outline: none;
        font-family: inherit;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 4px var(--primary-light);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .btn-save {
        background: var(--primary);
        color: white;
        border: none;
        padding: 16px 40px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1.1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: 0.3s;
        margin-top: 20px;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }

    .btn-save:hover {
        background: var(--secondary);
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(99, 102, 241, 0.3);
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @media (max-width: 900px) {
        .settings-layout { grid-template-columns: 1fr; }
        .settings-nav { position: static; display: flex; overflow-x: auto; gap: 10px; }
        .nav-item { white-space: nowrap; margin-bottom: 0; }
    }
</style>

<div class="dashboard-header" style="margin-bottom: 40px;">
    <h1>إعدادات النظام ⚙️</h1>
    <p>تحكم في كافة خصائص موقعك من مكان واحد بكل سهولة.</p>
</div>

<form action="<?= BASE_URL ?>/admin/settings/update" method="POST">
    <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">

    <div class="settings-layout">
        <aside class="settings-nav">
            <?php 
                $icons = [
                    'general' => 'fa-cog',
                    'contact' => 'fa-headset',
                    'appearance' => 'fa-paint-brush',
                    'social' => 'fa-share-alt',
                    'system' => 'fa-terminal'
                ];
                $labels = [
                    'general' => 'الإعدادات العامة',
                    'contact' => 'بيانات التواصل',
                    'appearance' => 'المظهر',
                    'social' => 'التواصل الاجتماعي',
                    'system' => 'النظام'
                ];
                $first = true;
                foreach ($settings as $group => $items):
            ?>
            <div class="nav-item <?= $first ? 'active' : '' ?>" onclick="showSection('<?= $group ?>', this)">
                <i class="fas <?= $icons[$group] ?? 'fa-cube' ?>"></i>
                <span><?= $labels[$group] ?? $group ?></span>
            </div>
            <?php $first = false; endforeach; ?>
        </aside>

        <main class="settings-content">
            <?php 
                $first = true;
                foreach ($settings as $group => $items):
            ?>
            <div id="section-<?= $group ?>" class="group-section <?= $first ? 'active' : '' ?>">
                <div class="group-title">
                    <i class="fas <?= $icons[$group] ?? 'fa-cube' ?>"></i>
                    <span><?= $labels[$group] ?? $group ?></span>
                </div>

                <?php 
                    $settingLabels = [
                        'site_name' => 'اسم الموقع / النظام',
                        'site_description' => 'وصف الموقع (SEO)',
                        'contact_email' => 'البريد الإلكتروني للتواصل',
                        'contact_phone' => 'رقم الهاتف / واتساب',
                        'footer_text' => 'نص حقوق الحقوق (Footer)',
                        'maintenance_mode' => 'وضع الصيانة',
                        'primary_color' => 'اللون الرئيسي للنظام',
                        'social_facebook' => 'رابط الفيسبوك',
                        'social_twitter' => 'رابط تويتر (X)',
                        'social_instagram' => 'رابط انستقرام'
                    ];
                    foreach ($items as $setting): 
                ?>
                <div class="form-group">
                    <label><?= $settingLabels[$setting['key']] ?? $setting['key'] ?></label>
                    <?php if (strlen($setting['value']) > 100): ?>
                        <textarea name="<?= $setting['key'] ?>" class="form-control" placeholder="أدخل <?= $setting['key'] ?>"><?= htmlspecialchars($setting['value']) ?></textarea>
                    <?php elseif ($setting['key'] === 'maintenance_mode'): ?>
                        <select name="<?= $setting['key'] ?>" class="form-control">
                            <option value="0" <?= $setting['value'] == '0' ? 'selected' : '' ?>>تعطيل وضع الصيانة (متاح للجميع)</option>
                            <option value="1" <?= $setting['value'] == '1' ? 'selected' : '' ?>>تفعيل وضع الصيانة (للمدراء فقط)</option>
                        </select>
                    <?php else: ?>
                        <input type="<?= strpos($setting['key'], 'email') !== false ? 'email' : 'text' ?>" name="<?= $setting['key'] ?>" class="form-control" value="<?= htmlspecialchars($setting['value']) ?>" placeholder="أدخل <?= $setting['key'] ?>">
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php $first = false; endforeach; ?>

            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i>
                <span>حفظ كافة التغييرات</span>
            </button>
        </main>
    </div>
</form>

<script>
    function showSection(groupId, navItem) {
        // Toggle Nav
        document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
        navItem.classList.add('active');

        // Toggle Section
        document.querySelectorAll('.group-section').forEach(el => el.classList.remove('active'));
        document.getElementById('section-' + groupId).classList.add('active');
    }
</script>
