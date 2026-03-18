<style>
    .trans-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .card { background: white; border-radius: var(--radius); border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    .card-body { padding: 30px; }

    .trans-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; border-bottom: 1px solid #f1f5f9; padding: 15px 0; }
    .trans-key { font-weight: 700; color: var(--text-muted); background: #f8fafc; padding: 10px 15px; border-radius: 8px; font-family: monospace; }
    .trans-value-input { width: 100%; padding: 10px 15px; border-radius: 8px; border: 2px solid #f1f5f9; outline: none; transition: 0.3s; font-family: inherit; font-weight: 600; }
    .trans-value-input:focus { border-color: var(--primary); background: white; }

    .btn-save { background: var(--primary); color: white; border: none; padding: 15px 40px; border-radius: 12px; font-weight: 800; font-size: 1.1rem; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: 0.3s; margin-top: 30px; }
    .btn-save:hover { background: var(--secondary); transform: translateY(-3px); }

    .search-trans { width: 100%; padding: 12px 20px; border-radius: 12px; border: 2px solid #f1f5f9; margin-bottom: 20px; outline: none; }
</style>

<div class="trans-header">
    <div>
        <h1>تعديل الترجمة : <?= htmlspecialchars($language['name']) ?> ✍️</h1>
        <p>قم بتعديل قيم النصوص للغة المحددة بدقة واحترافية.</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/languages" class="btn-subtle" style="text-decoration: none; font-weight: 700; color: var(--text-muted);"><i class="fas fa-arrow-right"></i> عودة للقائمة</a>
</div>

<div class="card">
    <div class="card-body">
        <div style="background: #f8fafc; padding: 20px; border-radius: 12px; margin-bottom: 30px; border: 1px dashed var(--primary);">
            <h4 style="margin-bottom: 15px;"><i class="fas fa-plus-circle"></i> إضافة مفتاح ترجمة جديد</h4>
            <form action="<?= BASE_URL ?>/admin/languages/add-key/<?= $language['id'] ?>" method="POST" style="display: flex; gap: 10px; align-items: flex-end;">
                <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">
                <div style="flex: 1;">
                    <label style="font-size: 0.8rem; font-weight: 700;">المفتاح (Key)</label>
                    <input type="text" name="key" class="form-control" placeholder="مثلاً: product_name" required style="padding: 10px; border-radius: 8px; border: 1px solid #ddd; width: 100%;">
                </div>
                <div style="flex: 1;">
                    <label style="font-size: 0.8rem; font-weight: 700;">القيمة الأولية</label>
                    <input type="text" name="value" class="form-control" placeholder="اسم المنتج" style="padding: 10px; border-radius: 8px; border: 1px solid #ddd; width: 100%;">
                </div>
                <button type="submit" class="btn-add" style="border: none; cursor: pointer; height: 42px; padding: 0 25px;"><i class="fas fa-plus"></i> إضافة</button>
            </form>
        </div>

        <input type="text" id="transSearch" class="search-trans" placeholder="ابحث عن مفتاح ترجمة معين (مثلاً: dashboard)..." onkeyup="filterTranslations()">

        <form action="<?= BASE_URL ?>/admin/languages/update-translations/<?= $language['id'] ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?= \Core\Session::csrf() ?>">

            <div id="transList">
                <?php foreach ($translations as $key => $value): ?>
                <div class="trans-row" data-key="<?= strtolower($key) ?>">
                    <div class="trans-key"><?= htmlspecialchars($key) ?></div>
                    <div class="trans-value">
                        <input type="text" name="values[<?= $key ?>]" class="trans-value-input" value="<?= htmlspecialchars($value) ?>" placeholder="أدخل الترجمة هنا...">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i>
                <span>حفظ ترجمات اللغة</span>
            </button>
        </form>
    </div>
</div>

<script>
    function filterTranslations() {
        const query = document.getElementById('transSearch').value.toLowerCase();
        const rows = document.querySelectorAll('.trans-row');
        
        rows.forEach(row => {
            const key = row.getAttribute('data-key');
            const valInput = row.querySelector('.trans-value-input').value.toLowerCase();
            
            if (key.includes(query) || valInput.includes(query)) {
                row.style.display = 'grid';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
