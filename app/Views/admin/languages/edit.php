<style>
    .form-container { max-width: 800px; margin: 0 auto; }
    .card { background: white; border-radius: var(--radius); border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    .card-body { padding: 40px; }

    .form-group { margin-bottom: 25px; }
    .form-group label { display: block; margin-bottom: 10px; font-weight: 700; color: var(--text-main); font-size: 0.95rem; }
    .form-control { width: 100%; padding: 14px; border-radius: 12px; border: 2px solid #f1f5f9; background: #f8fafc; font-weight: 600; outline: none; transition: 0.3s; font-family: inherit; }
    .form-control:focus { border-color: var(--primary); background: white; }

    .btn-save { background: var(--primary); color: white; border: none; padding: 16px 40px; border-radius: 12px; font-weight: 800; font-size: 1.1rem; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: 0.3s; width: 100%; justify-content: center; }
    .btn-save:hover { background: var(--secondary); transform: translateY(-3px); }

    .switch { position: relative; display: inline-block; width: 50px; height: 24px; }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 24px; }
    .slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
    input:checked + .slider { background-color: var(--primary); }
    input:checked + .slider:before { transform: translateX(26px); }
</style>

<div class="form-container">
    <div class="dashboard-header" style="margin-bottom: 30px;">
        <h1>تعديل اللغة 🌍</h1>
        <p>تعديل بيانات اللغة : <?= htmlspecialchars($language['name']) ?></p>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="<?= BASE_URL ?>/admin/languages/update/<?= $language['id'] ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">

                <div class="form-group">
                    <label>اسم اللغة</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($language['name']) ?>" required>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>كود اللغة (ISO) - لا يمكن تعديله</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($language['code']) ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>الاتجاه</label>
                        <select name="direction" class="form-control">
                            <option value="ltr" <?= $language['direction'] == 'ltr' ? 'selected' : '' ?>>من اليسار لليمين (LTR)</option>
                            <option value="rtl" <?= $language['direction'] == 'rtl' ? 'selected' : '' ?>>من اليمين لليسار (RTL)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 15px; background: #f8fafc; padding: 15px; border-radius: 12px;">
                    <label class="switch">
                        <input type="checkbox" name="is_default" value="1" <?= $language['is_default'] ? 'checked' : '' ?>>
                        <span class="slider"></span>
                    </label>
                    <span style="font-weight: 700; color: var(--text-main);">تعيين كـ لغة افتراضية للنظام</span>
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 15px; background: #f8fafc; padding: 15px; border-radius: 12px; margin-top: 10px;">
                    <label class="switch">
                        <input type="checkbox" name="status" value="1" <?= $language['status'] ? 'checked' : '' ?>>
                        <span class="slider"></span>
                    </label>
                    <span style="font-weight: 700; color: var(--text-main);">اللغة مفعلة</span>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i>
                    <span>حفظ التعديلات</span>
                </button>
            </form>
        </div>
    </div>
</div>
