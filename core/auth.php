<?php
declare(strict_types=1);
/**
 * core/auth.php
 * Centraliza funÃ§Ãµes de autenticaÃ§Ã£o / autorizaÃ§Ã£o
 *
 * âœ… NÃƒO inicia sessÃ£o aqui (bootstrap jÃ¡ inicia)
 * âœ… NÃƒO cria $pdo aqui (cada pÃ¡gina pega $pdo = getPDO() quando precisar)
 * âœ… Redirects sempre absolutos a partir da raiz (evita path quebrado)
 * âœ… Protege contra open redirect (nÃ£o aceita URL externa)
 */

defined('APP_BOOTSTRAPPED') or exit('No direct access');

/**
 * Redirect helper
 * - SÃ³ aceita caminhos internos (comeÃ§ando com "/")
 * - Se vier algo suspeito, cai no login
 */
function redirect(string $path): void
{
    $path = trim($path);

    // bloqueia URL absoluta externa (open redirect)
    if (preg_match('~^https?://~i', $path)) {
        $path = '/login.php';
    }

    // garante path absoluto interno
    if ($path === '' || $path[0] !== '/') {
        $path = '/login.php';
    }

    header('Location: ' . $path);
    exit();
}

/**
 * Exige login
 */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        redirect('/login.php');
    }
}

/**
 * Exige role
 * Ex: require_role(['admin','pro']);
 */
function require_role(array $roles): void
{
    $current = $_SESSION['role'] ?? null;

    if (!is_string($current) || $current === '') {
        redirect('/login.php');
    }

    if (!in_array($current, $roles, true)) {
        go_to_dashboard();
    }
}

/**
 * Vai para o dashboard correto baseado na role atual
 */
function go_to_dashboard(): void
{
    $role = $_SESSION['role'] ?? null;

    if (!is_string($role) || $role === '') {
        redirect('/login.php');
    }

    switch ($role) {
        case 'admin':
            redirect('/dashboards/admin/dashboard_admin.php');

        case 'pro':
        case 'trainer':
            redirect('/dashboards/pro/dashboard_pro.php');

        case 'user':
        case 'client':
        default:
            redirect('/dashboards/user/dashboard_client.php');
    }
}

