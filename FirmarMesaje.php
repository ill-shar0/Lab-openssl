<?php
// FirmarMesaje.php - Versión actualizada

echo "Iniciando verificacion de firma...<br>";

$mensaje = "Mensaje importante a firmar";

// Verificar que existe la firma
if (!file_exists('keys/firma_base64.txt')) {
    die("Error: No se encontro el archivo de firma. Ejecute primero firma7.php");
}

$firmaBase64 = file_get_contents('keys/firma_base64.txt');
$firmaBinaria = base64_decode($firmaBase64);

echo "Cargando clave publica...<br>";

// Usar la clave pública de firma7.php (que sabemos que funciona)
if (!file_exists('keys/public_key.pem')) {
    die("Error: No se encontro la clave publica. Ejecute firma7.php primero");
}

$publicKeyContent = file_get_contents('keys/public_key.pem');
$publicKey = openssl_pkey_get_public($publicKeyContent);

if ($publicKey === false) {
    die("Error: No se pudo cargar la clave publica: " . openssl_error_string());
}

echo "Verificando firma...<br>";

$resultado = openssl_verify($mensaje, $firmaBinaria, $publicKey, OPENSSL_ALGO_SHA256);

if (is_resource($publicKey) || $publicKey instanceof OpenSSLAsymmetricKey) {
    openssl_free_key($publicKey);
}

if ($resultado === 1) {
    echo "FIRMA VALIDA - El mensaje no fue alterado<br>";
} elseif ($resultado === 0) {
    echo "FIRMA INVALIDA - El mensaje fue alterado o la firma no coincide<br>";
} else {
    echo "ERROR en la verificacion: " . openssl_error_string() . "<br>";
}

echo "Verificacion completada<br>";
?>