<?php
// =====================================================================
// Fonctions utilitaires globales (chargées par Composer, section "files")
// =====================================================================


/** Échappe une valeur pour l'afficher dans du HTML */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirectio avec code 303 (après un POST) */
function redirect_to(string $url, int $code = 303): never
{
    header('Location: ' . $url, true, $code);
    exit;
}