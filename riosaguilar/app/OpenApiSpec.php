<?php

namespace App;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Documentación de Api de Marvin Raydel Rios Aguilar",
 *     description="API desarrollada por Marvin Raydel Rios Aguilar, para la Universidad Francisco Gavidia",
 *     @OA\Contact(email="ia.marvinrios@ufg.edu.sv"),
 *     @OA\License(name="Apache 2.0", url="http://www.apache.org/licenses/LICENSE-2.0.html")
 * )
 * @OA\Server(url="http://localhost:8000", description="Servidor Local de desarrollo")
 * @OA\SecurityScheme(securityScheme="bearerAuth", type="http", scheme="bearer", bearerFormat="JWT")
 * @OA\Tag(name="Zona", description="Mantenimiento de la tabla Zona en BD Catálogos")
 */
class OpenApiSpec
{
}