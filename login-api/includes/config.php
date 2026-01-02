<?php
session_start();

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'auth_system');

// Configuration SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'chalij68@gmail.com');
define('SMTP_PASS', 'mwzyndrxzusbqirt');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_FROM', 'chalij68@gmail.com');
define('SMTP_FROM_NAME', 'SecureAuth');

// Configuration du site
define('SITE_NAME', 'SecureAuth');
define('SITE_URL', 'http://' . $_SERVER['HTTP_HOST']);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 900);

// Connexion à la base de données funct getdatabase
function getDatabaseConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => true,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                PDO::ATTR_TIMEOUT => 5
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Erreur de connexion DB: " . $e->getMessage());
            
            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['db_error'] = "Service temporairement indisponible. Veuillez réessayer dans quelques instants.";
            }
            
            header('Content-Type: text/html; charset=utf-8');
            include __DIR__ . '/../templates/database_error.html';
            exit();
        }
    }
    
    return $pdo;
}

$pdo = getDatabaseConnection();


function sendVerificationEmail($to, $verificationCode) {
    require_once __DIR__ . '/mailer.php';
    
    $max_retries = 3;
    $delay = 2;
    
    for ($attempt = 1; $attempt <= $max_retries; $attempt++) {
        try {
            $mailer = new Mailer();
            $result = $mailer->sendVerificationEmail($to, $verificationCode);
            
            if ($result) {
                logEmail($to, 'Verification', 'SUCCESS', "Attempt $attempt");
                return true;
            }
            
            logEmail($to, 'Verification', 'FAILED', "Attempt $attempt - SMTP Error");
            
        } catch (Exception $e) {
            error_log("Email attempt $attempt failed: " . $e->getMessage());
            logEmail($to, 'Verification', 'FAILED', "Attempt $attempt - Exception: " . $e->getMessage());
        }
        
        if ($attempt < $max_retries) {
            sleep($delay * $attempt);
        }
    }
    
    backupVerificationCode($to, $verificationCode);
    return false;
}

// Fonction pour envoyer l'email de réinitialisation
function sendPasswordResetEmail($to, $resetToken) {
    require_once __DIR__ . '/mailer.php';
    
    try {
        $mailer = new Mailer();
        return $mailer->sendPasswordResetEmail($to, $resetToken);
    } catch (Exception $e) {
        error_log("Erreur reset email: " . $e->getMessage());
        logEmail($to, 'Password Reset', 'FAILED', $e->getMessage());
        return false;
    }
}

if (!function_exists('getDatabaseConnection')) {
    function getDatabaseConnection() {
        global $pdo;
        return $pdo;
    }
}

function backupVerificationCode($email, $code) {
    $backupKey = 'email_backup_' . md5($email);
    $_SESSION[$backupKey] = [
        'code' => $code,
        'timestamp' => time(),
        'email' => $email,
        'attempts' => 0,
        'max_attempts' => 3
    ];
    
    $backupMessage = sprintf("[%s] BACKUP - Email: %s - Code: %s - IP: %s\n",
        date('Y-m-d H:i:s'),
        $email,
        $code,
        $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
    );
    
    $backupDir = __DIR__ . '/../logs/';
    if (!file_exists($backupDir)) {
        @mkdir($backupDir, 0755, true);
    }
    
    $backupFile = $backupDir . 'backup_codes.log';
    @file_put_contents($backupFile, $backupMessage, FILE_APPEND | LOCK_EX);
    
    $_SESSION['backup_code_display'] = [
        'email' => $email,
        'code' => $code,
        'timestamp' => time()
    ];
    
    return true;
}

function logEmail($to, $type, $status, $details = '') {
    $logDir = __DIR__ . '/../logs/';
    if (!file_exists($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    
    $logFile = $logDir . 'emails.log';
    $logEntry = sprintf("[%s] TYPE: %-15s | TO: %-30s | STATUS: %-10s | IP: %-15s | DETAILS: %s\n",
        date('Y-m-d H:i:s'),$type,$to,$status,$_SERVER['REMOTE_ADDR'] ?? 'Unknown',$details
    );
    
    @file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// Fonctions pour genere le code de verification
function generateVerificationCode() {
    try {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    } catch (Exception $e) {
        return str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }
}

function generateResetToken() {
    try {
        return bin2hex(random_bytes(32));
    } catch (Exception $e) {
        return hash('sha256', uniqid(mt_rand(), true) . microtime(true));
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && 
           isset($_SESSION['verified']) && 
           $_SESSION['verified'] == 1 &&
           isset($_SESSION['login_time']) &&
           (time() - $_SESSION['login_time']) < (24 * 3600);
}

function redirectIfLoggedIn($url = 'dashboard.php') {
    if (isLoggedIn()) {
        header("Location: $url");
        exit();
    }
}

function requireLogin($url = 'login.php') {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header("Location: $url");
        exit();
    }
}

function cleanInput($data) {
    if (is_array($data)) {
        return array_map('cleanInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function checkBruteForce($email) {
    $pdo = getDatabaseConnection();
    
    $cutoff = time() - LOCKOUT_TIME;
    $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE attempt_time < ?");
    $stmt->execute([$cutoff]);
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as attempts FROM login_attempts WHERE email = ? AND attempt_time > ?");
    $stmt->execute([$email, $cutoff]);
    $result = $stmt->fetch();
    
    return $result['attempts'] >= MAX_LOGIN_ATTEMPTS;
}

function recordLoginAttempt($email, $success) {
    $pdo = getDatabaseConnection();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    $stmt = $pdo->prepare("
        INSERT INTO login_attempts (email, ip_address, user_agent, success, attempt_time) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$email, $ip, $userAgent, $success ? 1 : 0, time()]);
}

$directories = ['logs', 'temp_users', 'templates'];
foreach ($directories as $dir) {
    $dirPath = __DIR__ . '/../' . $dir;
    if (!file_exists($dirPath)) {
        @mkdir($dirPath, 0755, true);
    }
}

$logFile = __DIR__ . '/../logs/app.log';
if (!file_exists($logFile)) {
    @file_put_contents($logFile, "=== Application Log Started " . date('Y-m-d H:i:s') . " ===\n\n");
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

if (!isset($_SESSION['email_attempts'])) {
    $_SESSION['email_attempts'] = [];
}

function isValidEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    
    $pattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    return preg_match($pattern, $email);
}

function validatePassword($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une majuscule";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une minuscule";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un chiffre";
    }
    
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un caractère spécial";
    }
    
    return $errors;
}

function formatError($error) {
    return '<i class="fas fa-exclamation-circle me-2"></i>' . htmlspecialchars($error);
}

function formatSuccess($message) {
    return '<i class="fas fa-check-circle me-2"></i>' . htmlspecialchars($message);
}


/**
 * Génère un token CSRF
 * @return string
 */
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_tokens'])) {
        $_SESSION['csrf_tokens'] = [];
    }
    
    $expiredTime = time() - 7200;
    foreach ($_SESSION['csrf_tokens'] as $key => $tokenData) {
        if ($tokenData['created'] < $expiredTime) {
            unset($_SESSION['csrf_tokens'][$key]);
        }
    }
    
    $token = bin2hex(random_bytes(32));
    
    $_SESSION['csrf_tokens'][$token] = [
        'created' => time(),
        'used' => false
    ];
    
    return $token;
}

/**
 * Version simplifiée pour les débutants
 * @return string
 */

function generateSimpleCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Version simplifiée pour les débutants
 * @param string $token
 * @return bool
 */

function verifySimpleCsrfToken($token) {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    
    if (time() - $_SESSION['csrf_token_time'] > 3600) {
        unset($_SESSION['csrf_token'], $_SESSION['csrf_token_time']);
        return false;
    }
    
    unset($_SESSION['csrf_token'], $_SESSION['csrf_token_time']);
    return true;
}
?>
<link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">