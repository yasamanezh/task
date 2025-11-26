# API Documentation - Inventory Management System

## Authentication

API از Laravel Sanctum برای احراز هویت استفاده می‌کند.

### دریافت Token

```http
POST /api/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "message": "ورود موفقیت‌آمیز بود.",
    "token": "1|xxxxxxxxxxxx",
    "user": {
        "id": 1,
        "name": "User Name",
        "email": "user@example.com"
    }
}
```

### استفاده از Token

در تمام درخواست‌های بعدی، token را در header ارسال کنید:

```
Authorization: Bearer {token}
```

## Products API

### لیست محصولات

```http
GET /api/products?per_page=15&q=&category_id=&status=
Authorization: Bearer {token}
```

**Query Parameters:**
- `per_page`: تعداد محصولات در هر صفحه (پیش‌فرض: 15)
- `q`: جستجوی نام یا SKU
- `category_id`: فیلتر بر اساس دسته‌بندی
- `status`: فیلتر بر اساس وضعیت (draft, active, discontinued)

### دریافت یک محصول

```http
GET /api/products/{id}
Authorization: Bearer {token}
```

### ایجاد محصول

```http
POST /api/products
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "محصول نمونه",
    "slug": "sample-product",
    "sku": "SKU-001",
    "description": "توضیحات محصول",
    "price": 100000,
    "stock": 50,
    "low_stock_threshold": 10,
    "unit": "عدد",
    "status": "active",
    "alerts_enabled": true,
    "category_id": 1
}
```

### به‌روزرسانی محصول

```http
PUT /api/products/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "محصول به‌روز شده",
    "price": 120000,
    "stock": 75
}
```

### حذف محصول

```http
DELETE /api/products/{id}
Authorization: Bearer {token}
```

### اصلاح موجودی

```http
POST /api/products/{id}/adjust-stock
Authorization: Bearer {token}
Content-Type: application/json

{
    "quantity": 10
}
```

**نکته:** مقدار `quantity` می‌تواند مثبت (افزایش) یا منفی (کاهش) باشد.

## Categories API

### لیست دسته‌بندی‌ها

```http
GET /api/categories?tree=false
Authorization: Bearer {token}
```

**Query Parameters:**
- `tree`: اگر `true` باشد، ساختار درختی برگردانده می‌شود

### دریافت یک دسته‌بندی

```http
GET /api/categories/{id}
Authorization: Bearer {token}
```

### ایجاد دسته‌بندی

```http
POST /api/categories
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "دسته‌بندی نمونه",
    "slug": "sample-category",
    "description": "توضیحات دسته‌بندی",
    "parent_id": null,
    "is_active": true
}
```

### به‌روزرسانی دسته‌بندی

```http
PUT /api/categories/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "دسته‌بندی به‌روز شده",
    "description": "توضیحات جدید"
}
```

### حذف دسته‌بندی

```http
DELETE /api/categories/{id}
Authorization: Bearer {token}
```

## Postman Collection

فایل `postman_collection.json` در ریشه پروژه قرار دارد که می‌توانید آن را در Postman import کنید.

**نکات:**
1. متغیر `base_url` را به آدرس سرور خود تغییر دهید
2. بعد از login، token را در متغیر `sanctum_token` قرار دهید
3. تمام درخواست‌ها به صورت خودکار از token استفاده می‌کنند

## Authorization

تمام endpointها از Policies استفاده می‌کنند. کاربر باید دسترسی مناسب داشته باشد:
- `viewAny`: مشاهده لیست
- `view`: مشاهده جزئیات
- `create`: ایجاد
- `update`: به‌روزرسانی
- `delete`: حذف

