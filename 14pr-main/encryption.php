<?php

// Конфигурация шифрования чувствительных данных пользователя.
const ZFIT_ENCRYPTION_KEY = 'change_this_to_a_long_random_secret_key_32_bytes';
const ZFIT_ENCRYPTION_CIPHER = 'AES-256-CBC';

/**
 * Шифрует строковое значение для безопасного хранения в базе данных.
 * Возвращает base64-строку, содержащую IV и зашифрованный текст.
 */
function zfit_encrypt(string $plainText): ?string
{
    if ($plainText === '') {
        return '';
    }

    // Генерируем случайный IV для каждого значения
    $ivLength = openssl_cipher_iv_length(ZFIT_ENCRYPTION_CIPHER);
    $iv = openssl_random_pseudo_bytes($ivLength);

    $cipherText = openssl_encrypt(
        $plainText,
        ZFIT_ENCRYPTION_CIPHER,
        ZFIT_ENCRYPTION_KEY,
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($cipherText === false) {
        return null;
    }

    // Сохраняем IV вместе с шифртекстом (IV + CIPHERTEXT), кодируем в base64
    return base64_encode($iv . $cipherText);
}

/**
 * Расшифровывает значение, ранее полученное из zfit_encrypt().
 * В случае ошибки расшифровки возвращает null, чтобы не ломать страницу.
 */
function zfit_decrypt(?string $encoded): ?string
{
    if ($encoded === null || $encoded === '') {
        return $encoded;
    }

    $data = base64_decode($encoded, true);
    if ($data === false) {
        return null;
    }

    $ivLength = openssl_cipher_iv_length(ZFIT_ENCRYPTION_CIPHER);
    if (strlen($data) <= $ivLength) {
        return null;
    }

    $iv = substr($data, 0, $ivLength);
    $cipherText = substr($data, $ivLength);

    $plainText = openssl_decrypt(
        $cipherText,
        ZFIT_ENCRYPTION_CIPHER,
        ZFIT_ENCRYPTION_KEY,
        OPENSSL_RAW_DATA,
        $iv
    );

    return $plainText === false ? null : $plainText;
}

/**
 * Вспомогательная функция: аккуратно расшифровывает значение для вывода.
 * Если расшифровать не удалось, возвращает исходное значение как есть.
 */
function zfit_safe_decrypt_for_view(?string $value): ?string
{
    $decrypted = zfit_decrypt($value);
    return $decrypted === null ? $value : $decrypted;
}

?>
