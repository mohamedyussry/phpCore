# phpCore (Starter Kit)

إطار عمل (Framework) مبني بلغة PHP يعتمد على نمطية (MVC - Model View Controller). تم تصميم هذا الإطار ليكون بسيطاً، خفيف الوزن، ونقطة انطلاق ممتازة لأي مشروع ويب جديد بدون التعقيدات الموجودة في أطر العمل الضخمة.

## 🚀 المميزات

* **نمط MVC:** تنظيم الكود وفصل المنطق عن العرض (Views) وعن التعامل مع قواعد البيانات (Models).
* **موجه مسارات (Router) قوي:** إدارة مسارات الويب (Web) وواجهات برمجة التطبيقات (API) بسهولة.
* **إدارة القوالب (Layouts):** نظام بسيط لإدارة الترويسات والتذييلات (Header & Footer) الخاصة بالصفحات (مثل لوحة التحكم، الواجهة الأمامية، إلخ).
* **دعم قواعد البيانات:** فئة متكاملة جاهزة للتعامل مع PDO للاتصال الآمن بقواعد البيانات.
* **هيكلة نظيفة:** خالية من أية أكواد مشاريع سابقة، مما يتيح لك بناء مشروعك الخاص من الصفر بسرعة.

---

## 📂 هيكلية المجلدات

```text
phpcore/
├── app/
│   ├── Controllers/   # يحتوي على المتحكمات التي تعالج طلبات المستخدم (مثل HomeController)
│   ├── Models/        # يحتوي على النماذج الخاصة بالتواصل مع قاعدة البيانات
│   └── Views/         # صفحات العرض (HTML/PHP) مقسمة إلى مجلدات، بالإضافة لمجلد layouts
├── config/
│   └── database.php   # إعدادات الاتصال بقاعدة البيانات
├── core/              # ملفات النواة الخاصة بإطار العمل (Router, Controller, Model, Request, Response, Database)
├── logs/              # مجلد لحفظ سجلات الأخطاء (Error Logs)
├── public/            # نقطة الدخول للمشروع (Document Root). يحتوي على index.php وأصول الموقع (CSS, JS, Images)
├── routes/
│   ├── web.php        # مسارات التصفح الخاصة بالمشروع
│   └── api.php        # مسارات واجهة برمجة التطبيقات (API)
└── .htaccess          # إعدادات خادم Apache لتوجيه الطلبات إلى public/index.php
```

---

## 🛠️ دليل الاستخدام (كيف تبدأ مشروعك؟)

### 1- إعداد قاعدة البيانات
1. افتح ملف `config/database.php`.
2. قم بتعديل بيانات الاتصال (المضيف، اسم قاعدة البيانات، اسم المستخدم، وكلمة المرور) لتناسب بيئتك المحلية.

### 2- إنشاء المسارات (Routing)
تُدار جميع الطلبات الواردة من خلال ملفات المسارات في مجلد `routes/`. 
لإضافة صفحة جديدة، افتح `routes/web.php` وأضف المسار كالتالي:

```php
// مسار لعرض صفحة (GET Request)
$router->add('GET', '/about', [\App\Controllers\PageController::class, 'about']);

// مسار لإرسال نموذج (POST Request)
$router->add('POST', '/contact', [\App\Controllers\ContactController::class, 'send']);
```

### 3- إنشاء المتحكمات (Controllers)
أضف متحكماتك داخل مجلد `app/Controllers`. يجب أن ترث جميع المتحكمات من الفئة الأساسية `Core\Controller`.

```php
<?php
namespace App\Controllers;
use Core\Controller;

class PageController extends Controller {
    public function about() {
        // 'pages/about' هو مسار ملف العرض داخل مجلد Views
        // 'main' هو اسم الـ Layout المستخدم
        return $this->render('pages/about', [
            'title' => 'من نحن'
        ], 'main');
    }
}
```

### 4- إنشاء صفحات العرض (Views & Layouts)
* **المسار الأساسي:** `app/Views/`
* تُقسم الواجهات إلى مجلدات بأسماء منطقية. على سبيل المثال، قم بإنشاء مجلد `pages` بداخله ملف `about.php`.
* **العرض (Layout):** لإدارة الترويسات، يوجد مجلد `app/Views/layouts/` يحتوي على `header.php` و `footer.php`. عند استخدام دالة `$this->render()` مع الـ Layout الخاص بـ `main`، سيتم تلقائياً تجميع الهيدر والفوتر حول ملف الـ View الخاص بك.

مثال على ملف `app/Views/pages/about.php`:
```php
<div class="about-section">
    <h1><?php echo htmlspecialchars($title); ?></h1>
    <p>هذه هي الصفحة التعريفية بالموقع.</p>
</div>
```

### 5- النماذج وقواعد البيانات (Models)
تعامل مع قاعدة البيانات عن طريق إنشاء الفئات في `app/Models/`. يجب أن ترث الفئة من `Core\Model`.

مثال على نموذج:
```php
<?php
namespace App\Models;
use Core\Model;

class User extends Model {
    protected $table = 'users';

    // يمكنك إضافة دوال الاستعلام المخصصة هنا
}
```

---

## 💻 متطلبات التشغيل

* خادم محلي مثل XAMPP أو Laragon.
* نسخة PHP 7.4 فما فوق (توصية: PHP 8+).
* تفعيل إضافة PDO في PHP للتعامل مع قواعد البيانات.
* تفعيل `mod_rewrite` في خادم Apache (للعمل بشكل صحيح مع `.htaccess`).

---

## 🌟 انطلق!
بيئة العمل الآن فارغة وجاهزة لاستقبال أفكارك. لتبدأ مشروعاً جديداً، كل ما عليك هو تكرار هذا المستودع، إنشاء قاعدة البيانات، والبدء في كتابة الأكواد!
