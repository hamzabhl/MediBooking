<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../racine.php';

function getAppBaseUrl(): string
{
    global $base_url, $baseUrl;

    $raw = $base_url ?? $baseUrl ?? '';
    return rtrim((string) $raw, '/');
}

function redirectToRoute(string $route): void
{
    $base = getAppBaseUrl();
    $cleanRoute = ltrim($route, '/');
    $target = ($base !== '' ? $base : '') . '/' . $cleanRoute;

    if (!headers_sent()) {
        header("Location: {$target}");
        exit;
    }

    echo '<script>window.location.href=' . json_encode($target) . ';</script>';
    exit;
}

function isUserAuthenticated(): bool
{
    return !empty($_SESSION['user_id'])
        || !empty($_SESSION['id'])
        || !empty($_SESSION['user']);
}

function getCurrentUserRole(): string
{
    // Adjust if your role is stored under another key or nested array
    $role = $_SESSION['role'] ?? $_SESSION['user']['role'] ?? '';
    return strtolower(trim((string) $role));
}

function requireAuthenticatedSession(): void
{
    if (!isUserAuthenticated()) {
        $currentUri = $_SERVER['REQUEST_URI'] ?? '';
        if (
            $currentUri !== ''
            && !str_ends_with($currentUri, '/not-authenticated')
            && !str_ends_with($currentUri, '/401')
            && !str_ends_with($currentUri, '/login')
        ) {
            $_SESSION['redirect_after_login'] = $currentUri;
        }

        redirectToRoute('not-authenticated');
    }
}

function requireAdminRole(): void
{
    requireAuthenticatedSession();
    if (getCurrentUserRole() !== 'admin') {
        redirectToRoute('403');
    }
}

function requirePatientRole(): void
{
    requireAuthenticatedSession();
    if (getCurrentUserRole() !== 'patient') {
        redirectToRoute('403');
    }
}

function requireDoctorRole(): void
{
    requireAuthenticatedSession();
    if (getCurrentUserRole() !== 'doctor') {
        redirectToRoute('403');
    }
}

function requirePatientOrDoctorRole(): void
{
    requireAuthenticatedSession();
    if (getCurrentUserRole() !== 'patient' || getCurrentUserRole() !== 'doctor') {
        redirectToRoute('403');
    }
}

function requirePostRequest(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        redirectToRoute('405');
    }
}