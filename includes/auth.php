<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function start_admin_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('professor_admin_session');
        session_start();
    }
}

function admin_logged_in(): bool
{
    start_admin_session();
    return isset($_SESSION['admin_id'], $_SESSION['admin_name']);
}

function require_admin_json(): void
{
    if (!admin_logged_in()) {
        json_response(['ok' => false, 'message' => 'برای مشاهده این بخش باید وارد پنل استاد شوید.'], 401);
    }
}

function require_admin_page(): void
{
    if (!admin_logged_in()) {
        header('Location: index.php');
        exit;
    }
}

function admin_name(): string
{
    start_admin_session();
    return clean_text($_SESSION['admin_name'] ?? 'استاد', 90);
}
