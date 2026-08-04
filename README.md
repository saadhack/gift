# 🫙 Memory Jar

موقع يسمح لك بإنشاء "برطمان رقمي" لشخص تحبه، تضع بداخله رسائل وذكريات،
ثم تشارك رابطًا خاصًا معه ليفتح الرسائل بشكل عشوائي، رسالة في كل مرة.

مبني بـ **Laravel 12** + **MySQL** + **Blade** + **Tailwind CSS v4**.

---

## ⚠️ ملاحظة مهمة قبل البدء

هذا المشروع **كامل التفاصيل** (كل ملفات الكود الخاصة بالتطبيق: Controllers, Models,
Requests, Policies, Migrations, Routes, Views, Config) لكنه **بدون مجلد `vendor/`**
(ملفات مكتبة Laravel نفسها)، لأن تثبيتها يتطلب اتصال بالإنترنت عبر Composer وهو غير
متاح في بيئة التنفيذ التي أعمل بها. لتشغيل المشروع فعليًا على جهازك، تحتاج فقط لتنفيذ
خطوتين إضافيتين (composer install + npm install) الموضحتين بالأسفل — كل كود التطبيق
جاهز 100% ولا يحتاج أي تعديل.

---

## 🚀 خطوات التشغيل على جهازك

### 1) المتطلبات
- PHP >= 8.2
- Composer
- Node.js + npm
- MySQL

### 2) تثبيت الاعتماديات

```bash
cd memory-jar
composer install
npm install
```

### 3) إعداد ملف البيئة

```bash
cp .env.example .env
php artisan key:generate
```

عدّل بيانات قاعدة البيانات في `.env` إذا لزم الأمر:

```
DB_DATABASE=memory_jar
DB_USERNAME=root
DB_PASSWORD=
```

ثم أنشئ قاعدة البيانات فعليًا (مثال عبر mysql CLI):

```bash
mysql -u root -e "CREATE DATABASE memory_jar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 4) تشغيل الـ Migrations

```bash
php artisan migrate
```

اختياريًا، لإضافة بيانات تجريبية (مستخدم + برطمان + رسائل):

```bash
php artisan db:seed
```
بيانات الدخول التجريبية: `test@example.com` / `password`

### 5) تشغيل السيرفر

في تيرمينالين منفصلين:

```bash
php artisan serve
```

```bash
npm run dev
```

افتح المتصفح على: `http://127.0.0.1:8000`

---

## 📁 بنية المشروع وشرح كل جزء

### Authentication
`app/Http/Controllers/Auth/RegisteredUserController.php` و `AuthenticatedSessionController.php`
يطبّقان Register / Login / Logout يدويًا بأسلوب Laravel 12 الرسمي (نفس النمط الذي يولّده
Breeze)، مع `app/Http/Requests/Auth/LoginRequest.php` الذي يتعامل مع Rate Limiting لمنع
محاولات الدخول المتكررة. الصفحات المحمية تستخدم middleware `auth` في `routes/web.php`.

### Models والعلاقات
- `User` → `hasMany(Jar::class)`
- `Jar` → `belongsTo(User::class)` و `hasMany(Message::class)` مع scope `unopenedMessages()`
- `Message` → `belongsTo(Jar::class)`

### Controllers
- **JarController**: index / create / store (مع توليد `share_token` عشوائي فريد عبر
  `Str::random(32)` والتأكد من عدم تكراره) / show / destroy
- **MessageController**: store / destroy
- **PublicJarController**: show (صفحة الاستقبال العامة) و draw (سحب رسالة عشوائية
  غير مفتوحة عبر `inRandomOrder()`، وتحديث `is_opened` و `opened_at`)

### الحماية (Security)
- `app/Policies/JarPolicy.php` يمنع أي مستخدم من عرض/تعديل/حذف برطمان ليس ملكه
  (Laravel يكتشفها تلقائيًا بالـ naming convention، لا حاجة لتسجيلها يدويًا)
- الرابط العام `/jar/{share_token}` يستخدم Route Model Binding صريح على عمود
  `share_token` فقط (`{jar:share_token}`)، منفصل تمامًا عن الروابط الداخلية التي
  تُربط بـ `id` الافتراضي
- CSRF محمي تلقائيًا في كل الفورمات عبر `@csrf`

### قاعدة البيانات
- `onDelete('cascade')` على `user_id` في جدول jars وعلى `jar_id` في جدول messages
  (حذف المستخدم يحذف برطماناته، وحذف البرطمان يحذف رسائله تلقائيًا)
- `unique` على `share_token`
- index مركّب `(jar_id, is_opened)` لتسريع استعلام "أعطني الرسائل غير المفتوحة"

### Validation
- `StoreJarRequest`: `title` و `receiver_name` مطلوبان
- `StoreMessageRequest`: `content` مطلوب

### Views
- `layouts/app.blade.php`: تصميم عام بألوان هادئة (rose/purple/indigo gradient)، RTL،
  خط Cairo، Responsive عبر Tailwind grid
- `jars/index.blade.php`, `jars/create.blade.php`, `jars/show.blade.php`: لوحة تحكم
  المستخدم المسجل
- `public/jar.blade.php`: صفحة الاستقبال — برطمان بشكل رمزي 🫙 وزر "اسحب رسالة"

---

## 🗺️ خريطة الـ Routes

| Method | Route | الاستخدام | محمي؟ |
|---|---|---|---|
| GET | `/` | الصفحة الرئيسية | لا |
| GET/POST | `/login`, `/register` | تسجيل الدخول والتسجيل | ضيوف فقط |
| POST | `/logout` | تسجيل الخروج | نعم |
| GET | `/jars` | قائمة برطماناتي | نعم |
| GET | `/jars/create` | فورم إنشاء برطمان | نعم |
| POST | `/jars` | حفظ برطمان جديد | نعم |
| GET | `/jars/{jar}` | عرض تفاصيل برطمان | نعم (المالك فقط) |
| DELETE | `/jars/{jar}` | حذف برطمان | نعم (المالك فقط) |
| POST | `/jars/{jar}/messages` | إضافة رسالة | نعم (المالك فقط) |
| DELETE | `/jars/{jar}/messages/{message}` | حذف رسالة | نعم (المالك فقط) |
| GET | `/jar/{share_token}` | صفحة الاستقبال العامة | لا |
| POST | `/jar/{share_token}/draw` | سحب رسالة عشوائية | لا |

---

## 🔧 تطوير مستقبلي مقترح
- إشعار بالبريد عند فتح رسالة
- Email verification لتفعيل الحساب
- تخصيص ألوان الثيم فعليًا حسب حقل `theme` في العرض
- إمكانية ترتيب الرسائل بدل السحب العشوائي فقط
