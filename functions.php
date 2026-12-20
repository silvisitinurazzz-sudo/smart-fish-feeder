<?php
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function redirect($url) {
    header("Location: $url");
    exit;
}
function active_menu($page, $current) {
    return $page === $current ? 'active' : '';
}
function add_notification(PDO $pdo, string $title, string $message, string $type = 'info'): void {
    $stmt = $pdo->prepare("INSERT INTO notifications (title, message, type) VALUES (?, ?, ?)");
    $stmt->execute([$title, $message, $type]);
}
