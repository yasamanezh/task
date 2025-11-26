<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Real-time Inventory API",
 *     description="مستندات API سیستم مدیریت موجودی لحظه‌ای"
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="سرور اصلی"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="توکن ایجاد شده توسط Laravel Sanctum"
 * )
 */
class OpenApi
{
    // کلاس صرفاً برای نگه‌داشتن Annotationهاست.
}

