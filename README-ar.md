# المطبخ السوري (Syrian Cooking)

## نظرة عامة

**المطبخ السوري** هو منصة ويب متكاملة للوصفات السورية الأصيلة، تم بناؤها باستخدام Laravel 11. تهدف المنصة إلى:
- الحفاظ على التراث السوري في الطهي
- جمع ونشر الوصفات السورية الأصيلة
- توفير سوق رقمي للطهاة لبيع وصفاتهم المدفوعة
- بناء مجتمع حول المطبخ السوري العريق

---

## التقنيات المستخدمة (Tech Stack)

| التقنية | الإصدار | الاستخدام |
|---------|---------|-----------|
| Laravel | 11.x | إطار العمل الرئيسي (Backend) |
| PHP | ^8.2 | لغة البرمجة |
| SQLite | - | قاعدة البيانات الافتراضية |
| Bootstrap | 4/5 | الواجهة الأمامية |
| jQuery | 2.2.4 | مكتبة JavaScript |
| Font Awesome | 4.x | أيقونات |
| Google Fonts | Amiri + Tajawal | الخطوط العربية |
| Vite | ^5.0 | أداة بناء الأصول |
| Eloquent ORM | - | التعامل مع قاعدة البيانات |
| Blade | - | نظام القوالب |
| Session-based Auth | - | نظام المصادقة |

---

## قاعدة البيانات (Database Schema)

### جدول: `users`
| العمود | النوع | الوصف |
|--------|------|-------|
| id | bigint PK | المعرف الفريد |
| name | string | اسم المستخدم |
| email | string unique | البريد الإلكتروني |
| email_verified_at | timestamp nullable | تاريخ تأكيد البريد الإلكتروني |
| role | string (user/chef/admin) | دور المستخدم |
| bio | text nullable | السيرة الذاتية للشيف |
| avatar | string nullable | الصورة الشخصية |
| earnings | decimal(10,2) | أرباح الشيف من المبيعات |
| password | string | كلمة المرور (مشفرة) |
| remember_token | string nullable | توكن تذكرني |
| timestamps | created_at, updated_at | أوقات الإنشاء والتحديث |

### جدول: `recipes`
| العمود | النوع | الوصف |
|--------|------|-------|
| id | bigint PK | المعرف الفريد |
| cuisine_id | FK → cuisines.id | المطبخ التابع له |
| chef_id | FK → users.id | الشيف الذي أنشأها |
| name | string | اسم الوصفة |
| description | text | وصف الوصفة |
| kitchen | string | اسم المطبخ (نص) |
| ingredients | text | المكونات (سطراً بسطر) |
| steps | longText | خطوات التحضير (سطراً بسطر) |
| image | string nullable | مسار الصورة |
| image_3d | string nullable | صورة ثلاثية الأبعاد |
| video_url | string nullable | رابط فيديو (يوتيوب) |
| price | decimal(8,2) | السعر (0 = مجاني) |
| is_special | boolean | وصفة مميزة |
| rating | decimal(3,2) | متوسط التقييم |
| total_ratings | integer | عدد التقييمات |
| views | integer | عدد المشاهدات |
| is_published | boolean | منشور أم لا |
| timestamps | created_at, updated_at | أوقات الإنشاء والتحديث |
| Foreign Keys: cuisine_id → cuisines(id) on delete cascade, chef_id → users(id) on delete cascade |

### جدول: `cuisines`
| العمود | النوع | الوصف |
|--------|------|-------|
| id | bigint PK | المعرف الفريد |
| name | string unique | اسم المطبخ (مثل: المطبخ الحلبي) |
| description | text nullable | وصف المطبخ |
| icon_image | string nullable | صورة الأيقونة |

### جدول: `purchases`
| العمود | النوع | الوصف |
|--------|------|-------|
| id | bigint PK | المعرف الفريد |
| user_id | FK → users.id | المشتري |
| recipe_id | FK → recipes.id | الوصفة المشتراة |
| price_paid | decimal(8,2) | المبلغ المدفوع |
| purchased_at | timestamp | تاريخ الشراء |
| timestamps | created_at, updated_at | أوقات الإنشاء والتحديث |
| Unique Constraint: (user_id, recipe_id) |

### جدول: `ratings`
| العمود | النوع | الوصف |
|--------|------|-------|
| id | bigint PK | المعرف الفريد |
| user_id | FK → users.id | المقيّم |
| recipe_id | FK → recipes.id | الوصفة المقيّمة |
| rating | integer (1-5) | التقييم |
| comment | text nullable | التعليق |
| timestamps | created_at, updated_at | أوقات الإنشاء والتحديث |

### جدول: `chef_requests`
| العمود | النوع | الوصف |
|--------|------|-------|
| id | bigint PK | المعرف الفريد |
| user_id | FK → users.id | المستخدم طالب الصلاحية |
| status | string (pending/approved/rejected) | حالة الطلب |
| timestamps | created_at, updated_at | أوقات الإنشاء والتحديث |

### جداول أخرى (Laravel defaults):
- `cache` - نظام التخزين المؤقت
- `jobs` - نظام الطوابير
- `sessions` - جلسات المستخدمين
- `password_reset_tokens` - توكنات إعادة تعيين كلمة المرور

---

## الأدوار والصلاحيات (Roles & Permissions)

### 1. **مستخدم (User)** - `role: user`
- تصفح الوصفات
- شراء الوصفات المدفوعة
- تقييم الوصفات المشتراة
- طلب صلاحية شيف
- عرض المشتريات

### 2. **شيف (Chef)** - `role: chef`
- كل صلاحيات المستخدم العادي
- إنشاء وتعديل وحذف وصفاته الخاصة
- الحصول على أرباح من بيع الوصفات
- ربحه يضاف لحسابه تلقائياً عند كل عملية شراء

### 3. **أدمن (Admin)** - `role: admin`
- كل الصلاحيات
- لوحة تحكم متكاملة
- إدارة المستخدمين (ترقية، حذف)
- إدارة المطابخ (إضافة، حذف)
- إدارة الوصفات (إنشاء، تعديل، حذف أي وصفة)
- الموافقة على طلبات الشيف أو رفضها
- رؤية إحصائيات الموقع (عدد الوصفات، المستخدمين، المشتريات)

---

## المسارات (Routes)

### الصفحات العامة:
| المسار | الوظيفة |
|--------|---------|
| `GET /` | الصفحة الرئيسية - عرض الوصفات مع فلترة وبحث |
| `GET /recipes/{id}` | عرض تفاصيل وصفة محددة |
| `GET /lang/{locale}` | تبديل اللغة (ar/en) |

### المصادقة:
| المسار | الوظيفة |
|--------|---------|
| `GET /login` | صفحة تسجيل الدخول |
| `POST /login` | تسجيل الدخول (Rate Limited: 5/دقيقة) |
| `GET /register` | صفحة إنشاء حساب جديد |
| `POST /register` | إنشاء حساب (Rate Limited: 3/دقيقة) |
| `POST /logout` | تسجيل الخروج |
| `POST /request-chef` | طلب صلاحية شيف |

### الوصفات (Chef/User):
| المسار | الوظيفة |
|--------|---------|
| `GET /recipes/create` | صفحة إنشاء وصفة جديدة (Chef/Admin فقط) |
| `POST /recipes` | حفظ وصفة جديدة |
| `GET /recipes/{id}/edit` | صفحة تعديل وصفة |
| `PUT /recipes/{id}` | تحديث وصفة |
| `DELETE /recipes/{id}` | حذف وصفة |
| `POST /recipes/{id}/purchase` | شراء وصفة (الأرباح تضاف للشيف) |
| `POST /recipes/{id}/rating` | تقييم وصفة |

### المشتريات:
| المسار | الوظيفة |
|--------|---------|
| `GET /purchases` | عرض مشتريات المستخدم |
| `POST /purchases/{id}` | شراء وصفة (مع إضافة الأرباح للشيف) |

### لوحة التحكم (Admin):
| المسار | الوظيفة |
|--------|---------|
| `GET /admin/dashboard` | لوحة التحكم الرئيسية |
| `GET /admin/recipes` | إدارة الوصفات |
| `GET /admin/recipes/create` | إضافة وصفة جديدة |
| `POST /admin/recipes` | حفظ وصفة جديدة |
| `GET /admin/recipes/{id}/edit` | تعديل وصفة |
| `PUT /admin/recipes/{id}` | تحديث وصفة |
| `DELETE /admin/recipes/{id}` | حذف وصفة |
| `GET /admin/cuisines` | إدارة المطابخ |
| `GET /admin/cuisines/create` | إضافة مطبخ جديد |
| `POST /admin/cuisines` | حفظ مطبخ جديد |
| `DELETE /admin/cuisines/{id}` | حذف مطبخ |
| `GET /admin/users` | إدارة المستخدمين |
| `GET /admin/users/{id}/make-chef` | ترقية مستخدم إلى شيف |
| `DELETE /admin/users/{id}` | حذف مستخدم |
| `POST /admin/chef-requests/{id}/approve` | الموافقة على طلب شيف |
| `POST /admin/chef-requests/{id}/reject` | رفض طلب شيف |

---

## الميزات الكاملة

### 1. نظام ثنائي اللغة (Bilingual)
- دعم كامل للغة العربية (RTL) والإنجليزية (LTR)
- ترجمة فورية لجميع عناصر الموقع
- زر تبديل اللغة في الشريط العلوي والقائمة المنسدلة

### 2. الوصفات (Recipes)
- عرض الوصفات في بطاقات جذابة (Plate Cards)
- صور للوصفات مع معاينة مسبقة
- فلترة حسب المطبخ والنوع (مجاني/مدفوع)
- بحث نصي في أسماء الوصفات
- ترتيب حسب التقييم
- تصنيف الوصفات المميزة (Special)
- إحصائيات المشاهدات والتقييمات
- قائمة مكونات تفاعلية مع Checkbox
- خطوات تحضير مرقمة
- رابط فيديو يوتيوب للتحضير
- أزرار مشاركة على وسائل التواصل الاجتماعي

### 3. الشراء (Purchases)
- وصفات مجانية للجميع
- وصفات مدفوعة بنظام شراء لمرة واحدة
- أرباح الشيف تضاف تلقائياً عند كل عملية شراء
- قائمة مشتريات لكل مستخدم
- حماية المحتوى المدفوع (غير المشترين لا يرون التفاصيل الكاملة)

### 4. نظام التقييم (Ratings)
- تقييم الوصفات من 1 إلى 5 نجوم
- تعليق اختياري مع كل تقييم
- متوسط التقييم الإجمالي للوصفة
- يمكن فقط للمشترين أو الشيف صاحب الوصفة التقييم

### 5. المطابخ (Cuisines)
- تصنيف الوصفات حسب المطبخ
- عرض المطابخ في الصفحة الرئيسية
- رابط لكل مطبخ لفلترة الوصفات التابعة له
- إدارة كاملة من لوحة التحكم

### 6. لوحة التحكم (Admin Dashboard)
- إحصائيات: عدد الوصفات، المستخدمين، الطهاة، المشتريات
- طلبات صلاحية الشيف المعلقة مع إمكانية القبول/الرفض
- إجراءات سريعة لإضافة المحتوى
- إدارة كاملة للمستخدمين مع ترقيتهم
- إدارة كاملة للوصفات مع معاينة الصور
- إدارة كاملة للمطابخ

### 7. نظام الأمان
- منع الحذف التلقائي (Cascade Delete Protection)
- حماية من تعديل الصلاحيات عبر Mass Assignment
- تحديد معدل الطلبات (Rate Limiting) للمصادقة
- التحقق من الصلاحيات في كل عملية
- تشفير كلمات المرور
- CSRF Protection

### 8. الصفحة الرئيسية
- Hero Section مع صورة خلفية جذابة
- أقسام المطابخ (Regions)
- قسم البحث والفلترة المتقدم
- الوصفات المميزة (Featured)
- جميع الوصفات مع Pagination
- قسم الدعوة للتسجيل (CTA)
- قصة المطبخ السوري

### 9. التصميم (UI/UX)
- تدرجات لونية دافئة (بني، ذهبي، تراكوتا)
- خط Amiri للعناوين (serif عربي) وخط Tajawal للنصوص
- تأثيرات Hover أنيقة
- تصميم متجاوب (Responsive) لجميع الشاشات
- Preloader أنيق
- شريط أخبار متحرك (Ticker)
- نافذة بحث متقدمة
- Footer مع روابط سريعة ومعلومات الاتصال

---

## الملفات الرئيسية (Key Files)

### Models (الموديلات)
- `app/Models/User.php` - المستخدم مع العلاقات: recipes, purchases, ratings, isChef(), isAdmin(), isRegularUser()
- `app/Models/Recipe.php` - الوصفة مع العلاقات: cuisine, chef, purchases, ratings + isFree(), isPaid(), isPurchasedBy(), isRatedBy(), getUserRating()
- `app/Models/Cuisine.php` - المطبخ مع العلاقة: recipes
- `app/Models/Purchase.php` - عملية الشراء مع العلاقات: user, recipe
- `app/Models/Rating.php` - التقييم مع العلاقات: user, recipe
- `app/Models/ChefRequest.php` - طلب صلاحية شيف مع العلاقة: user

### Controllers (التحكمات)
- `app/Http/Controllers/RecipeController.php` - عرض وتصفح وإنشاء وتعديل وحذف وشراء وتقييم الوصفات
- `app/Http/Controllers/AuthController.php` - تسجيل الدخول/الخروج، إنشاء حساب، طلب صلاحية شيف، تبديل اللغة
- `app/Http/Controllers/AdminController.php` - لوحة التحكم: إدارة المستخدمين، المطابخ، الوصفات، طلبات الشيف
- `app/Http/Controllers/PurchaseController.php` - عرض المشتريات وشراء الوصفات

### Views (الصفحات)
- `resources/views/layouts/app.blade.php` - الهيكل الرئيسي (Header, Nav, Footer)
- `resources/views/index.blade.php` - الصفحة الرئيسية
- `resources/views/recipe/show.blade.php` - صفحة تفاصيل الوصفة
- `resources/views/recipe/create.blade.php` - إنشاء وصفة جديدة
- `resources/views/recipe/edit.blade.php` - تعديل وصفة
- `resources/views/auth/login.blade.php` - تسجيل الدخول
- `resources/views/auth/register.blade.php` - إنشاء حساب
- `resources/views/purchases/my-purchases.blade.php` - مشترياتي
- `resources/views/admin/layout.blade.php` - هيكل لوحة التحكم
- `resources/views/admin/dashboard.blade.php` - لوحة التحكم الرئيسية
- `resources/views/admin/recipes/index.blade.php` - إدارة الوصفات
- `resources/views/admin/recipes/create.blade.php` - إضافة وصفة
- `resources/views/admin/recipes/edit.blade.php` - تعديل وصفة
- `resources/views/admin/cuisines/index.blade.php` - إدارة المطابخ
- `resources/views/admin/cuisines/create.blade.php` - إضافة مطبخ
- `resources/views/admin/users/index.blade.php` - إدارة المستخدمين

### Middleware
- `app/Http/Middleware/LanguageMiddleware.php` - وسيط اللغة لتطبيق لغة الجلسة على التطبيق

---

## مكونات الصفحة الرئيسية

1. **Hero Section** - شريط ترحيبي مع صورة خلفية وتدرج لوني
2. **Syrian Regions** - عرض المطابخ السورية كبطاقات
3. **Search & Filter** - بحث نصي، فلترة حسب المطبخ والنوع
4. **Featured Recipes** - الوصفات المميزة (is_special = true)
5. **All Recipes** - جميع الوصفات مع Pagination
6. **Call to Action** - دعوة للتسجيل أو إضافة وصفة
7. **Story Section** - قصة المطبخ السوري

---

## مكونات صفحة الوصفة

1. **Hero Image** - صورة الوصفة مع التدرج اللوني
2. **Actions Bar** - تقييم، مشاهدات، شارة مميزة
3. **Description** - وصف الوصفة
4. **Ingredients** - المكونات مع Checkbox تفاعلي
5. **Steps** - خطوات التحضير المرقمة
6. **Video** - فيديو يوتيوب للتحضير
7. **Ratings** - التقييمات مع نموذج إضافة تقييم
8. **Sidebar** - السعر، معلومات الوصفة (مشاهدات، تقييم، مطبخ، شيف، تاريخ)
9. **Share** - أزرار مشاركة على وسائل التواصل
10. **Admin Actions** - أزرار تعديل/حذف للمخولين

---

## الإحصائيات (Seed Data)

المشروع يأتي مع بيانات اختبارية تشمل:
- 5 مطابخ: حلبي، شامي، دمشقي، ريفي، بحري
- 8 وصفات تجريبية: فتوش، كباب حلبية، شوربة العدس، محلبية، شيش طاووق، ورق عنب، حمص الشام، كنافة نابلسية
- مستخدم شيف: chef@example.com
- مستخدم أدمن: admin@test.com (عبر أمر Artisan)

---

## أوامر Artisan المتاحة

| الأمر | الوظيفة |
|-------|---------|
| `php artisan recipe:add-test` | إضافة وصفة اختبارية مع صورة |
| `php artisan migrate` | تشغيل الترحيلات |
| `php artisan db:seed` | تعبئة قاعدة البيانات بالبيانات الأولية |
| `php artisan key:generate` | توليد مفتاح التطبيق |
| `php artisan storage:link` | ربط التخزين العام |
| `php artisan serve` | تشغيل خادم التطوير |
| `php artisan test` | تشغيل الاختبارات |

---

## التثبيت والتشغيل

```bash
# Clone المشروع
git clone <repository-url>
cd final-project

# تثبيت dependencies PHP
composer install

# تثبيت dependencies JavaScript
npm install

# نسخ ملف البيئة
cp .env.example .env

# توليد مفتاح التطبيق
php artisan key:generate

# تشغيل الترحيلات
php artisan migrate

# تعبئة قاعدة البيانات
php artisan db:seed

# ربط التخزين العام
php artisan storage:link

# تشغيل خادم التطوير
php artisan serve

# تشغيل Vite (في نافذة أخرى)
npm run dev
```

---

## ملاحظات إضافية

- **حسابات الاختبار**: بعد تشغيل seeders، يمكنك تسجيل الدخول بحساب chef@example.com (كلمة المرور: password)
- **إنشاء أدمن**: استخدم الأمر `php artisan recipe:add-test` لإنشاء حساب admin@test.com (كلمة المرور: admin123)
- **اللغة الافتراضية**: العربية (يمكن تغييرها إلى الإنجليزية عبر زر تبديل اللغة)
- **المشروع مُجهز للتطوير المحلي** باستخدام SQLite ولا يحتاج إلى إعداد خادم قاعدة بيانات منفصل
