<?php
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/roles.php';

/**
 * Summary of start_app_session
 *
 * @return void
 * Dhmiourgei h anakta to uparxon session me austhres ruthmiseis asfaleias
 * (idios helper me to Helpdesk, Week 05).
 */
function start_app_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    /* Aporriptei mh egkura Session IDs pou exei steilei o xrhsths.
    Meiwnei ton kinduno epithesewn session fixation. */
    ini_set('session.use_strict_mode', '1');
    /* To Session ID metaferetai mono mesw cookies (oxi mesa sto URL). */
    ini_set('session.use_only_cookies', '1');
    /* To onoma tou cookie. To cookie periexei MONO to session ID, oxi password h rolo. */
    session_name('LIBRARYSESSID');
    /* lifetime 0: lhgei otan kleisei o browser.
    path '/': isxuei se olo to site.
    secure: stelnetai mono mesw HTTPS, otan h sundesh einai HTTPS.
    httponly: h JavaScript den mporei na to diavasei (document.cookie).
    samesite Lax: periorizei thn apostolh tou apo alla sites (meiwsh kindunou CSRF). */
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    /* Diavazei to session ID apo to Cookie header h ekdidei neo ID. */
    session_start();
}

/**
 * Summary of require_login
 * Elegxei oti uparxei sundedemenos xrhsths (energo session me user_id).
 * An DEN uparxei:
 *  - gia API (json = true): epistrefei 401 se JSON,
 *  - gia selida (json = false): anakateuthunei sth forma sundeshs ths dhmosias selidas.
 * @param bool $json true gia API, false gia selida HTML
 * @param string $base_path '' h '../', analoga me ton fakelo ths selidas
 * @return void
 */
function require_login(bool $json = true, string $base_path = ''): void {
    start_app_session();
    if (isset($_SESSION['user_id'])) {
        return; // O xrhsths einai sundedemenos, h selida sunexizei kanonika.
    }
    if ($json == true) {
        send_json(401, ['ok' => false, 'message' => 'Απαιτείται σύνδεση.']);
    }
    // Xwris energo session: anakateuthunsh sth selida sundeshs (#login anoigei thn kartela Sundesh).
    header('Cache-Control: no-store');
    header('Location: ' . $base_path . 'index.html#login');
    exit;
}

/**
 * Summary of require_role
 * Elegxos prosvashs vasei rolou (RBAC). Vasizetai sto require_admin() tou Helpdesk.
 * 1. An o xrhsths den einai sundedemenos -> require_login() (401 h selida sundeshs).
 * 2. An einai sundedemenos me ALLO rolo -> HTTP 403 kai mhnuma "Forbidden Action".
 * 3. An exei ton swsto rolo -> return kai h selida sunexizei.
 * O rolos diavazetai apo to session (to evale ekei o server sto login), pote apo ton browser.
 * @param int $role_id O rolos pou epitrepetai (ROLE_MEMBER h ROLE_LIBRARIAN)
 * @param bool $json true gia API, false gia selida HTML
 * @param string $base_path '' h '../', gia ta links ths selidas sfalmatos
 * @return void
 */
function require_role(int $role_id, bool $json = true, string $base_path = ''): void {
    require_login($json, $base_path);
    if ((int) $_SESSION['role_id'] === $role_id) {
        return; // Swstos rolos, epitrepetai h prosvash.
    }
    http_response_code(403);
    header('Cache-Control: no-store');
    if ($json == true) {
        send_json(403, ['ok' => false, 'message' => 'Forbidden Action']);
    }
    // Selida HTML: emfanizoume th selida "Forbidden Action" me to koino header/navbar/footer.
    $page_title = 'Forbidden Action';
    require __DIR__ . '/../includes/header.php';
    require __DIR__ . '/../includes/navbar.php';
    require __DIR__ . '/../includes/forbidden.php';
    require __DIR__ . '/../includes/footer.php';
    // Stamata h ektelesh: to periexomeno ths prostateumenhs selidas den stelnetai pote.
    exit;
}

/**
 * Summary of csrf_token
 * Dhmiourgei ena tuxaio CSRF token kai to apothhkeuei sto session.
 * H random_bytes(32) dhmiourgei 32 kruptografika tuxaia bytes kai h bin2hex()
 * ta metatrepei se 64 dekaeksadikous xarakthres.
 * @return string
 */
function csrf_token(): string {
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Summary of require_csrf
 * Apotrepei epitheseis CSRF: diavazei to token apo thn kefalida X-CSRF-Token
 * tou aithmatos kai to sugkrinei me to token tou session.
 * An den tairiazoun, epistrefei 403 se JSON kai termatizei to script.
 * @return void
 */
function require_csrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(csrf_token(), $token)) {
        send_json(403, ['ok' => false, 'message' => 'Μη έγκυρο CSRF token.']);
    }
}
