<?php
// Crear carpeta keys si no existe
if (!is_dir('keys')) {
    mkdir('keys', 0777, true);
}

// CONFIGURACIÓN CORREGIDA para Windows/XAMPP
$config = array(
    "config" => "C:/xampp/apache/conf/openssl.cnf", // Ruta crítica
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
    "digest_alg" => "sha256"
);

// Verificar si el archivo de configuración existe
if (!file_exists($config["config"])) {
    die(" Error: Archivo de configuración OpenSSL no encontrado en: " . $config["config"]);
}

// Generar par de claves CON VERIFICACIÓN DE ERROR
$resource = openssl_pkey_new($config);

if ($resource === false) {
    $error = openssl_error_string();
    die(" Error generando claves: " . $error);
}

echo " Claves generadas correctamente<br>";

// Extraer la clave privada
$exportSuccess = openssl_pkey_export($resource, $privateKeyPem, null, $config);

if (!$exportSuccess) {
    die(" Error exportando clave privada: " . openssl_error_string());
}

// Extraer la clave pública
$keyDetails = openssl_pkey_get_details($resource);
if ($keyDetails === false) {
    die(" Error obteniendo detalles de clave: " . openssl_error_string());
}

$publicKeyPem = $keyDetails["key"];

// Guardar claves en disco
file_put_contents('keys/private_key.pem', $privateKeyPem);
file_put_contents('keys/public_key.pem', $publicKeyPem);

echo " Claves guardadas en disco<br>";

// Leer la clave privada desde disco
$privateKeyPem = file_get_contents('keys/private_key.pem');
$resourcePrivateKey = openssl_pkey_get_private($privateKeyPem);

if ($resourcePrivateKey === false) {
    die(" Error cargando clave privada: " . openssl_error_string());
}

// Datos a firmar
$datos = "Mensaje importante a firmar";

// Crear la firma
if (openssl_sign($datos, $firma, $resourcePrivateKey, OPENSSL_ALGO_SHA256)) {
    echo " Firma creada correctamente<br>";
    $firmaBase64 = base64_encode($firma);
    echo "Firma en base64: " . $firmaBase64 . "<br>";
    
    // Guardar la firma
    file_put_contents('keys/firma.dat', $firma);
    file_put_contents('keys/firma_base64.txt', $firmaBase64);
} else {
    echo " Error al crear la firma: " . openssl_error_string() . "<br>";
}

// Liberar recursos
openssl_free_key($resourcePrivateKey);
echo " Proceso completado exitosamente";
?>