<?php
declare(strict_types=1);

function is_active(string $page): bool
{
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    return (bool)preg_match('/' . preg_quote($page, '/') . '(\.php)?$/', $uri);
}

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
