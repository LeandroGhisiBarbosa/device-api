<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Device Management API",
 *     version="1.0.0",
 *     description="API para gerenciamento de dispositivos móveis",
 *     @OA\Contact(
 *         email="admin@snapbot.com.br",
 *         name="SNAPBOT GESTÃO E COMUNICAÇÃO LTDA"
 *     )
 * )
 * 
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Device Management API Server"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
class SwaggerController extends Controller
{
    //
}
