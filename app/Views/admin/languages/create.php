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
</style>

<div class="form-container">
    <div class="dashboard-header" style="margin-bottom: 30px; text-align: center;">
        <h1>إضافة لغة جديدة 🌍</h1>
        <p>قم بزيادة انتشار نظامك عبر إضافة لغات جديدة لجمهورك.</p>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="<?= BASE_URL ?>/admin/languages/store" method="POST">
                <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">

                <div class="form-group">
                    <label>اسم اللغة</label>
                    <input type="text" name="name" class="form-control" placeholder="مثلاً: الفرنسية (Français)" required>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>كود اللغة (ISO)</label>
                        <input type="text" name="code" class="form-control" placeholder="مثلاً: fr" required>
                    </div>
                    <div class="form-group">
                        <label>الاتجاه</label>
                        <select name="direction" class="form-control">
                            <option value="ltr">من اليسار لليمين (LTR)</option>
                            <option value="rtl">من اليمين لليسار (RTL)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i>
                    <span>حفظ اللغة الجديدة</span>
                </button>
            </form>
        </div>
    </div>
</div>
