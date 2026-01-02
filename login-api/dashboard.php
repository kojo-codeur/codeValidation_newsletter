<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['verified']) || $_SESSION['verified'] != 1) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$current_user = $stmt->fetch();
$is_admin = $current_user['is_admin'] ?? 0;

require_once 'includes/mailer.php';

$success_message = '';
$error_message = '';

// ========== GESTION DES FORMULAIRES ==========

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $new_username = cleanInput($_POST['username']);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;
    
    if (!empty($new_username)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, newsletter_subscribed = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$new_username, $newsletter, $_SESSION['user_id']]);
            
            $_SESSION['username'] = $new_username;
            $current_user['username'] = $new_username;
            $current_user['newsletter_subscribed'] = $newsletter;
            
            $success_message = "✅ Profil mis à jour avec succès !";
            
        } catch (PDOException $e) {
            $error_message = "❌ Erreur : " . $e->getMessage();
        }
    }
}

elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (password_verify($current_password, $current_user['password'])) {
        if ($new_password == $confirm_password) {
            if (strlen($new_password) >= 8) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("
                    INSERT INTO password_history 
                    (user_id, ip_address, changed_at) 
                    VALUES (?, ?, NOW())
                ");
                $stmt->execute([$_SESSION['user_id'], $_SERVER['REMOTE_ADDR'] ?? 'Unknown']);
                
                $stmt = $pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                
                $success_message = "Mot de passe changé avec succès !";
            } else {
                $error_message = "Le mot de passe doit contenir au moins 8 caractères";
            }
        } else {
            $error_message = "Les nouveaux mots de passe ne correspondent pas";
        }
    } else {
        $error_message = "Mot de passe actuel incorrect";
    }
}

elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_newsletter']) && $is_admin) {
    $subject = cleanInput($_POST['subject']);
    $content = cleanInput($_POST['content']);
    $send_to = $_POST['send_to'];
    
    if (empty($subject) || empty($content)) {
        $error_message = "Veuillez remplir tous les champs";
    } else {

        switch($send_to) {
            case 'all':
                $sql = "SELECT id, email, username FROM users";
                break;
            case 'verified':
                $sql = "SELECT id, email, username FROM users WHERE verified = 1";
                break;
            case 'admins':
                $sql = "SELECT id, email, username FROM users WHERE is_admin = 1";
                break;
            case 'subscribers':
            default:
                $sql = "SELECT id, email, username FROM users WHERE newsletter_subscribed = 1";
                break;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $subscribers = $stmt->fetchAll();
        
        $success_count = 0;
        $fail_count = 0;
        $errors = [];
        
        if (count($subscribers) > 0) {
            $mailer = new Mailer();
            
           
            $available_methods = get_class_methods($mailer);
            error_log("Méthodes disponibles dans Mailer: " . print_r($available_methods, true));
            
            foreach ($subscribers as $subscriber) {
                try {
           
                    $result = $mailer->sendNewsletter($subscriber['email'], $subject, $content);
                    
                    if ($result) {
                        $success_count++;
                        error_log("Newsletter envoyée avec succès à: " . $subscriber['email']);
                    } else {
                        $fail_count++;
                        $errors[] = "Échec pour: " . $subscriber['email'];
                        error_log("Échec envoi newsletter à: " . $subscriber['email']);
                    }
                    
                } catch (Exception $e) {
                    $fail_count++;
                    $errors[] = "Exception pour " . $subscriber['email'] . ": " . $e->getMessage();
                    error_log("Exception newsletter: " . $e->getMessage());
                }
                
                usleep(100000);
            }
            
            
            try {
            
                $pdo->exec("
                    CREATE TABLE IF NOT EXISTS newsletter_campaigns (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        subject VARCHAR(255) NOT NULL,
                        content TEXT NOT NULL,
                        sent_to VARCHAR(50) NOT NULL,
                        recipients_count INT DEFAULT 0,
                        success_count INT DEFAULT 0,
                        fail_count INT DEFAULT 0,
                        sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                        created_by INT,
                        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                ");
                
                $stmt = $pdo->prepare("
                    INSERT INTO newsletter_campaigns 
                    (subject, content, sent_to, recipients_count, success_count, fail_count, sent_at, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
                ");
                $stmt->execute([$subject, $content, $send_to, count($subscribers), $success_count, $fail_count, $_SESSION['user_id']]);
                
            } catch (Exception $e) {
                error_log("Erreur enregistrement newsletter: " . $e->getMessage());
            }
            
            if ($success_count > 0) {
                $success_message = "Newsletter envoyée à $success_count abonné(s) sur " . count($subscribers) . " !";
                if ($fail_count > 0) {
                    $success_message .= " ($fail_count échec(s))";
                    
                    file_put_contents('newsletter_errors.log', date('Y-m-d H:i:s') . " - " . implode("\n", $errors) . "\n", FILE_APPEND);
                }
            } else {
                $error_message = "❌ Échec de l'envoi de la newsletter à tous les destinataires. Vérifiez la configuration email.";
                if (!empty($errors)) {
                    $error_message .= "<br><small>" . implode("<br>", array_slice($errors, 0, 5)) . "</small>";
                }
            }
            
        } else {
            $error_message = "❌ Aucun destinataire trouvé pour cette catégorie";
        }
    }
}

elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_user']) && $is_admin) {
    $username = cleanInput($_POST['new_username']);
    $email = cleanInput($_POST['new_email']);
    $password = $_POST['new_password'];
    $is_admin_user = isset($_POST['new_is_admin']) ? 1 : 0;
    $is_verified = isset($_POST['new_verified']) ? 1 : 0;
    $newsletter = isset($_POST['new_newsletter']) ? 1 : 0;
    
    if (empty($username) || empty($email) || empty($password)) {
        $error_message = "Veuillez remplir tous les champs obligatoires";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Adresse email invalide";
    } else {
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error_message = "Cette adresse email est déjà utilisée";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO users 
                    (username, email, password, is_admin, verified, newsletter_subscribed, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([$username, $email, $hashed_password, $is_admin_user, $is_verified, $newsletter]);
                
                $success_message = "Utilisateur créé avec succès !";
                
            } catch (PDOException $e) {
                $error_message = "Erreur : " . $e->getMessage();
            }
        }
    }
}

elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_user']) && $is_admin) {
    $user_id = $_POST['user_id'];
    $username = cleanInput($_POST['edit_username']);
    $email = cleanInput($_POST['edit_email']);
    $is_admin_user = isset($_POST['edit_is_admin']) ? 1 : 0;
    $is_verified = isset($_POST['edit_verified']) ? 1 : 0;
    $newsletter = isset($_POST['edit_newsletter']) ? 1 : 0;
    
    if (!empty($username) && !empty($email)) {
        try {
            $stmt = $pdo->prepare("
                UPDATE users 
                SET username = ?, email = ?, is_admin = ?, verified = ?, newsletter_subscribed = ?, updated_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$username, $email, $is_admin_user, $is_verified, $newsletter, $user_id]);
            $success_message = "Utilisateur mis à jour avec succès !";
            
        } catch (PDOException $e) {
            $error_message = "Erreur : " . $e->getMessage();
        }
    }
}

elseif (isset($_GET['delete_user']) && $is_admin) {
    $user_id = intval($_GET['delete_user']);

    if ($user_id != $_SESSION['user_id']) {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success_message = "Utilisateur supprimé avec succès !";
            
        } catch (PDOException $e) {
            $error_message = "Erreur : " . $e->getMessage();
        }
    } else {
        $error_message = "Vous ne pouvez pas supprimer votre propre compte";
    }
}

// ========== RÉCUPÉRATION DES DONNÉES ==========

$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");

$stats = [];
$stats['total_users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['verified_users'] = $pdo->query("SELECT COUNT(*) FROM users WHERE verified = 1")->fetchColumn();
$stats['admin_users'] = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 1")->fetchColumn();
$stats['newsletter_subscribers'] = $pdo->query("SELECT COUNT(*) FROM users WHERE newsletter_subscribed = 1")->fetchColumn();
$stats['today_logins'] = $pdo->query("SELECT COUNT(*) FROM login_attempts WHERE success = 1 AND DATE(FROM_UNIXTIME(attempt_time)) = CURDATE()")->fetchColumn();
$stats['failed_logins'] = $pdo->query("SELECT COUNT(*) FROM login_attempts WHERE success = 0 AND DATE(FROM_UNIXTIME(attempt_time)) = CURDATE()")->fetchColumn();
$stats['new_users_today'] = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()")->fetchColumn();

$users = [];
if ($is_admin) {
    $users = $pdo->query("
        SELECT u.*, 
               (SELECT COUNT(*) FROM login_attempts la WHERE la.email COLLATE utf8mb4_unicode_ci = u.email COLLATE utf8mb4_unicode_ci AND la.success = 1) as login_count,
               (SELECT MAX(attempt_time) FROM login_attempts la WHERE la.email COLLATE utf8mb4_unicode_ci = u.email COLLATE utf8mb4_unicode_ci AND la.success = 1) as last_activity
        FROM users u 
        ORDER BY u.created_at DESC
    ")->fetchAll();
}

$recent_activities = $pdo->query("
    SELECT la.*, COALESCE(u.username, la.email) as display_name
    FROM login_attempts la 
    LEFT JOIN users u ON la.email COLLATE utf8mb4_unicode_ci = u.email COLLATE utf8mb4_unicode_ci
    WHERE la.success = 1 
    ORDER BY la.attempt_time DESC 
    LIMIT 10
")->fetchAll();

$newsletter_campaigns = [];
if ($is_admin) {
    try {
        $newsletter_campaigns = $pdo->query("
            SELECT nc.*, u.username as sender_name 
            FROM newsletter_campaigns nc 
            LEFT JOIN users u ON nc.created_by = u.id 
            ORDER BY nc.sent_at DESC LIMIT 5
        ")->fetchAll();
    } catch (Exception $e) {
        $newsletter_campaigns = [];
    }
}

$last_7_days = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime("-$i days"));
    
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM login_attempts 
        WHERE DATE(FROM_UNIXTIME(attempt_time)) = ? AND success = 1
    ");
    $stmt->execute([$date]);
    $login_count = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM users 
        WHERE DATE(created_at) = ?
    ");
    $stmt->execute([$date]);
    $user_count = $stmt->fetchColumn();
    
    $last_7_days[] = [
        'date' => $label,
        'logins' => $login_count,
        'new_users' => $user_count
    ];
}

$system_info = [
    'php_version' => phpversion(),
    'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
    'mysql_version' => $pdo->query("SELECT VERSION()")->fetchColumn(),
    'memory_usage' => round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB'
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | SecureAuth Pro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #2ecc71;
            --info: #17a2b8;
            --warning: #f39c12;
            --danger: #e74c3c;
            --dark: #2c3e50;
            --light: #f8f9fa;
            --sidebar-width: 280px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--dark);
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        
        .user-avatar-large {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            font-weight: 700;
            color: white;
            border: 4px solid rgba(255,255,255,0.2);
            margin: 0 auto 20px;
        }
        
        .nav-section {
            padding: 25px;
        }
        
        .nav-section-title {
            color: rgba(255,255,255,0.5);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            padding-left: 10px;
        }
        
        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 15px;
            transition: all 0.3s;
            margin-bottom: 8px;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
        }
        
        .nav-link-custom:hover,
        .nav-link-custom.active {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(10px);
        }
        
        .nav-link-custom i {
            width: 25px;
            font-size: 1.2rem;
            margin-right: 15px;
        }
        
        /* Contenu principal */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Header top */
        .header-top {
            background: white;
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Statistiques */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin-bottom: 25px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }
        
        .stat-value {
            font-size: 3rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        
        /* Widgets */
        .widget {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .widget-header {
            padding: 25px 30px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .widget-body {
            padding: 30px;
        }
        
        /* Tables */
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table-custom {
            margin-bottom: 0;
        }
        
        .table-custom thead th {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            border: none;
            padding: 20px;
            font-weight: 600;
        }
        
        .table-custom tbody td {
            padding: 20px;
            vertical-align: middle;
            border-color: #f0f0f0;
        }
        
        /* Badges */
        .badge-custom {
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .badge-admin { 
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
        }
        
        .badge-user { 
            background: linear-gradient(135deg, #4ecdc4, #44a08d);
            color: white;
        }
        
        .badge-verified { 
            background: linear-gradient(135deg, #51cf66, #40c057);
            color: white;
        }
        
        .badge-pending { 
            background: linear-gradient(135deg, #ffd93d, #ffb347);
            color: white;
        }
        
        /* Boutons */
        .btn-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            padding: 15px 35px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
        }
        
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(67, 97, 238, 0.4);
            color: white;
        }
        
        /* Formulaires */
        .form-control-custom {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 15px 20px;
            transition: all 0.3s;
        }
        
        .form-control-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: var(--primary);
                color: white;
                border: none;
                width: 50px;
                height: 50px;
                border-radius: 10px;
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .header-top {
                flex-direction: column;
                gap: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Quick stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .quick-stat {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            transition: all 0.3s;
        }
        
        .quick-stat:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

    <button class="mobile-menu-btn" id="mobileMenuBtn" style="display: none;">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="user-avatar-large">
                <?php echo strtoupper(substr($current_user['username'], 0, 1)); ?>
            </div>
            <h4 class="mb-2"><?php echo htmlspecialchars($current_user['username']); ?></h4>
            <small class="opacity-75"><?php echo htmlspecialchars($current_user['email']); ?></small>
            <?php if ($is_admin): ?>
            <div class="mt-3">
                <span class="badge-custom badge-admin">
                    <i class="fas fa-crown me-1"></i>Administrateur
                </span>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Mon Compte</div>
            <button class="nav-link-custom active" onclick="showSection('dashboard')">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </button>
            <button class="nav-link-custom" onclick="showSection('profile')">
                <i class="fas fa-user-circle"></i>
                <span>Mon Profil</span>
            </button>
            <button class="nav-link-custom" onclick="showSection('security')">
                <i class="fas fa-shield-alt"></i>
                <span>Sécurité</span>
            </button>
        </div>
        
        <?php if ($is_admin): ?>
        <div class="nav-section">
            <div class="nav-section-title">Administration</div>
            <button class="nav-link-custom" onclick="showSection('users')">
                <i class="fas fa-users"></i>
                <span>Utilisateurs</span>
                <span class="badge-custom badge-info ms-2"><?php echo $stats['total_users']; ?></span>
            </button>
            <button class="nav-link-custom" onclick="showSection('newsletter')">
                <i class="fas fa-newspaper"></i>
                <span>Newsletter</span>
                <span class="badge-custom badge-info ms-2"><?php echo $stats['newsletter_subscribers']; ?></span>
            </button>
            <button class="nav-link-custom" onclick="showSection('analytics')">
                <i class="fas fa-chart-line"></i>
                <span>Analytiques</span>
            </button>
        </div>
        <?php endif; ?>
        
        <div class="nav-section">
            <div class="nav-section-title">Actions rapides</div>
            <a href="index.php" class="nav-link-custom">
                <i class="fas fa-home"></i>
                <span>Accueil</span>
            </a>
            <a href="logout.php" class="nav-link-custom" style="color: #ff6b6b;">
                <i class="fas fa-sign-out-alt"></i>
                <span>Déconnexion</span>
            </a>
        </div>
    </div>
    
    <div class="main-content" id="mainContent">
        <div class="header-top">
            <div>
                <h3 class="mb-2" id="pageTitle">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                        <li class="breadcrumb-item active" id="breadcrumbCurrent">Dashboard</li>
                    </ol>
                </nav>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-gradient" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-plus me-2"></i>Actions rapides
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="showSection('profile')"><i class="fas fa-user me-2"></i>Mon profil</a></li>
                        <?php if ($is_admin): ?>
                        <li><a class="dropdown-item" href="#" onclick="showSection('users')"><i class="fas fa-user-plus me-2"></i>Gérer utilisateurs</a></li>
                        <li><a class="dropdown-item" href="#" onclick="showSection('newsletter')"><i class="fas fa-newspaper me-2"></i>Envoyer newsletter</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <?php if ($success_message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <div><?php echo $success_message; ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <div><?php echo $error_message; ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Section Dashboard -->
        <div id="dashboard-section">
            <div class="quick-stats">
                <div class="quick-stat">
                    <div class="stat-icon" style="width: 50px; height: 50px; font-size: 1.5rem; margin: 0 auto 15px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="mb-1"><?php echo $stats['total_users']; ?></h4>
                    <p class="text-muted mb-0">Utilisateurs total</p>
                </div>
                <div class="quick-stat">
                    <div class="stat-icon" style="width: 50px; height: 50px; font-size: 1.5rem; margin: 0 auto 15px; background: linear-gradient(135deg, #4cc9f0, #4361ee);">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <h4 class="mb-1"><?php echo $stats['today_logins']; ?></h4>
                    <p class="text-muted mb-0">Connexions aujourd'hui</p>
                </div>
                <div class="quick-stat">
                    <div class="stat-icon" style="width: 50px; height: 50px; font-size: 1.5rem; margin: 0 auto 15px; background: linear-gradient(135deg, #f72585, #b5179e);">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h4 class="mb-1"><?php echo $stats['verified_users']; ?></h4>
                    <p class="text-muted mb-0">Vérifiés</p>
                </div>
                <div class="quick-stat">
                    <div class="stat-icon" style="width: 50px; height: 50px; font-size: 1.5rem; margin: 0 auto 15px; background: linear-gradient(135deg, #7209b7, #3a0ca3);">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4 class="mb-1"><?php echo $stats['admin_users']; ?></h4>
                    <p class="text-muted mb-0">Administrateurs</p>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-lg-8">
                    <div class="widget">
                        <div class="widget-header">
                            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Activité des 7 derniers jours</h5>
                        </div>
                        <div class="widget-body">
                            <canvas id="activityChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="widget h-100">
                        <div class="widget-header">
                            <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Répartition</h5>
                        </div>
                        <div class="widget-body">
                            <canvas id="distributionChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="widget">
                        <div class="widget-header">
                            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Derniers utilisateurs</h5>
                            <?php if ($is_admin): ?>
                            <a href="#" onclick="showSection('users')" class="btn btn-sm btn-gradient">Voir tout</a>
                            <?php endif; ?>
                        </div>
                        <div class="widget-body p-0">
                            <div class="table-responsive">
                                <table class="table table-custom table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Utilisateur</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $recent_users = array_slice($users, 0, 5);
                                        foreach ($recent_users as $user): 
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar-large" style="width: 40px; height: 40px; font-size: 16px; margin-right: 15px;">
                                                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($user['username']); ?></strong><br>
                                                        <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                            <td>
                                                <?php if ($user['verified']): ?>
                                                <span class="badge-custom badge-verified">✓</span>
                                                <?php else: ?>
                                                <span class="badge-custom badge-pending">✗</span>
                                                <?php endif; ?>
                                                <?php if ($user['is_admin']): ?>
                                                <span class="badge-custom badge-admin ms-1">A</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="widget">
                        <div class="widget-header">
                            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Activité récente</h5>
                        </div>
                        <div class="widget-body">
                            <div class="activity-timeline">
                                <?php 
                                $recent_activities_limited = array_slice($recent_activities, 0, 6);
                                foreach ($recent_activities_limited as $activity): 
                                ?>
                                <div class="activity-item d-flex mb-3">
                                    <div class="activity-icon me-3">
                                        <i class="fas fa-sign-in-alt text-success"></i>
                                    </div>
                                    <div class="activity-content flex-grow-1">
                                        <div class="d-flex justify-content-between">
                                            <strong><?php echo htmlspecialchars($activity['display_name']); ?></strong>
                                            <small class="text-muted"><?php echo date('H:i', $activity['attempt_time']); ?></small>
                                        </div>
                                        <small class="text-muted">Connexion depuis <?php echo $activity['ip_address']; ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="profile-section" style="display: none;">
            <h2 class="mb-4"><i class="fas fa-user-circle me-2"></i>Mon Profil</h2>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="widget">
                        <div class="widget-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom d'utilisateur</label>
                                        <input type="text" 
                                               class="form-control form-control-custom" 
                                               name="username" 
                                               value="<?php echo htmlspecialchars($current_user['username']); ?>"
                                               required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Adresse email</label>
                                        <input type="email" 
                                               class="form-control form-control-custom" 
                                               value="<?php echo htmlspecialchars($current_user['email']); ?>"
                                               disabled>
                                        <small class="text-muted">L'email ne peut pas être modifié</small>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               name="newsletter" 
                                               id="newsletter"
                                               <?php echo ($current_user['newsletter_subscribed'] ?? 0) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="newsletter">
                                            Recevoir la newsletter
                                        </label>
                                    </div>
                                </div>
                                
                                <button type="submit" name="update_profile" class="btn btn-gradient">
                                    <i class="fas fa-save me-2"></i>Mettre à jour le profil
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="widget">
                        <div class="widget-body">
                            <h5 class="mb-3">Informations du compte</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>ID:</strong> 
                                    <code><?php echo $_SESSION['user_id']; ?></code>
                                </li>
                                <li class="mb-2">
                                    <strong>Membre depuis:</strong> 
                                    <?php echo date('d/m/Y', strtotime($current_user['created_at'])); ?>
                                </li>
                                <li class="mb-2">
                                    <strong>Dernière connexion:</strong> 
                                    <?php echo $current_user['last_login'] ? date('d/m/Y H:i', strtotime($current_user['last_login'])) : 'Jamais'; ?>
                                </li>
                                <li>
                                    <strong>Rôle:</strong> 
                                    <?php if ($is_admin): ?>
                                    <span class="badge-custom badge-admin">Administrateur</span>
                                    <?php else: ?>
                                    <span class="badge-custom badge-user">Utilisateur</span>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="security-section" style="display: none;">
            <h2 class="mb-4"><i class="fas fa-shield-alt me-2"></i>Sécurité</h2>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="widget">
                        <div class="widget-body">
                            <h5 class="mb-3">Changer le mot de passe</h5>
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Mot de passe actuel</label>
                                    <input type="password" 
                                           class="form-control form-control-custom" 
                                           name="current_password" 
                                           required>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nouveau mot de passe</label>
                                        <input type="password" 
                                               class="form-control form-control-custom" 
                                               name="new_password" 
                                               id="newPassword"
                                               required
                                               minlength="8">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Confirmer</label>
                                        <input type="password" 
                                               class="form-control form-control-custom" 
                                               name="confirm_password" 
                                               id="confirmPassword"
                                               required>
                                    </div>
                                </div>
                                
                                <div class="password-strength mb-4">
                                    <div class="progress mb-2" style="height: 8px;">
                                        <div class="progress-bar" id="passwordStrength" style="width: 0%;"></div>
                                    </div>
                                    <small class="text-muted" id="passwordHint"></small>
                                </div>
                                
                                <button type="submit" name="change_password" class="btn btn-gradient">
                                    <i class="fas fa-key me-2"></i>Changer le mot de passe
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($is_admin): ?>
        <div id="users-section" style="display: none;">
            <h2 class="mb-4"><i class="fas fa-users me-2"></i>Gestion des utilisateurs</h2>
            
            <div class="widget mb-4">
                <div class="widget-body">
                    <h5 class="mb-3">Créer un nouvel utilisateur</h5>
                    <form method="POST" action="" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Nom d'utilisateur *</label>
                            <input type="text" class="form-control form-control-custom" name="new_username" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control form-control-custom" name="new_email" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Mot de passe *</label>
                            <input type="password" class="form-control form-control-custom" name="new_password" required minlength="8">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Options</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="new_is_admin" id="newIsAdmin">
                                <label class="form-check-label" for="newIsAdmin">Administrateur</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="new_verified" id="newVerified" checked>
                                <label class="form-check-label" for="newVerified">Vérifié</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="new_newsletter" id="newNewsletter" checked>
                                <label class="form-check-label" for="newNewsletter">Newsletter</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="create_user" class="btn btn-gradient">
                                <i class="fas fa-user-plus me-2"></i>Créer l'utilisateur
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="widget">
                <div class="widget-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Liste des utilisateurs</h5>
                    <div class="input-group" style="width: 300px;">
                        <input type="text" class="form-control form-control-custom" placeholder="Rechercher..." id="searchUsers">
                    </div>
                </div>
                <div class="widget-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Utilisateur</th>
                                    <th>Email</th>
                                    <th>Inscription</th>
                                    <th>Connexions</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTable">
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar-large" style="width: 40px; height: 40px; font-size: 16px; margin-right: 15px;">
                                                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                                <span class="badge-custom badge-info ms-1">Vous</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                    <td><?php echo $user['login_count'] ?? 0; ?></td>
                                    <td>
                                        <?php if ($user['verified']): ?>
                                        <span class="badge-custom badge-verified">✓ Vérifié</span>
                                        <?php else: ?>
                                        <span class="badge-custom badge-pending">✗ En attente</span>
                                        <?php endif; ?>
                                        <?php if ($user['is_admin']): ?>
                                        <span class="badge-custom badge-admin ms-1">Admin</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" 
                                                    class="btn btn-outline-primary"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editUserModal"
                                                    onclick="loadUserData(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="?delete_user=<?php echo $user['id']; ?>" 
                                               class="btn btn-outline-danger"
                                               onclick="return confirm('Supprimer cet utilisateur ?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Section Newsletter -->
        <div id="newsletter-section" style="display: none;">
            <h2 class="mb-4"><i class="fas fa-newspaper me-2"></i>Newsletter</h2>
            
            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="quick-stat">
                        <h4 class="mb-1"><?php echo $stats['total_users']; ?></h4>
                        <p class="text-muted mb-0">Tous les utilisateurs</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="quick-stat">
                        <h4 class="mb-1"><?php echo $stats['verified_users']; ?></h4>
                        <p class="text-muted mb-0">Vérifiés</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="quick-stat">
                        <h4 class="mb-1"><?php echo $stats['admin_users']; ?></h4>
                        <p class="text-muted mb-0">Administrateurs</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="quick-stat">
                        <h4 class="mb-1"><?php echo $stats['newsletter_subscribers']; ?></h4>
                        <p class="text-muted mb-0">Abonnés</p>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire newsletter -->
            <div class="widget">
                <div class="widget-body">
                    <form method="POST" action="" id="newsletterForm">
                        <div class="mb-3">
                            <label class="form-label">Destinataires</label>
                            <select class="form-select form-control-custom" name="send_to" id="sendToSelect" required>
                                <option value="subscribers">Abonnés newsletter (<?php echo $stats['newsletter_subscribers']; ?> personnes)</option>
                                <option value="all">Tous les utilisateurs (<?php echo $stats['total_users']; ?> personnes)</option>
                                <option value="verified">Utilisateurs vérifiés (<?php echo $stats['verified_users']; ?> personnes)</option>
                                <option value="admins">Administrateurs (<?php echo $stats['admin_users']; ?> personnes)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Sujet *</label>
                            <input type="text" 
                                   class="form-control form-control-custom" 
                                   name="subject" 
                                   placeholder="Sujet de la newsletter"
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contenu *</label>
                            <div class="mb-2">
                                <small class="text-muted">Tags disponibles: {username}, {email}, {date}</small>
                            </div>
                            <textarea class="form-control form-control-custom" 
                                      name="content" 
                                      rows="10"
                                      placeholder="Contenu de la newsletter..."
                                      required></textarea>
                        </div>
                        
                        <div class="alert alert-info" id="recipientInfo">
                            <i class="fas fa-info-circle me-2"></i>
                            Cette newsletter sera envoyée à <span id="recipientCount"><?php echo $stats['newsletter_subscribers']; ?></span> personnes.
                        </div>
                        
                        <button type="submit" name="send_newsletter" class="btn btn-gradient" id="sendNewsletterBtn">
                            <i class="fas fa-paper-plane me-2"></i>Envoyer la newsletter
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Historique des campagnes -->
            <?php if (!empty($newsletter_campaigns)): ?>
            <div class="widget mt-4">
                <div class="widget-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Historique des campagnes</h5>
                </div>
                <div class="widget-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Sujet</th>
                                    <th>Destinataires</th>
                                    <th>Statut</th>
                                    <th>Envoyé par</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($newsletter_campaigns as $campaign): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($campaign['sent_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($campaign['subject']); ?></td>
                                    <td><?php echo htmlspecialchars($campaign['sent_to']); ?> (<?php echo $campaign['recipients_count']; ?>)</td>
                                    <td>
                                        <?php if ($campaign['success_count'] > 0): ?>
                                        <span class="badge-custom badge-success">Réussi (<?php echo $campaign['success_count']; ?>)</span>
                                        <?php endif; ?>
                                        <?php if ($campaign['fail_count'] > 0): ?>
                                        <span class="badge-custom badge-danger ms-1">Échec (<?php echo $campaign['fail_count']; ?>)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($campaign['sender_name'] ?? 'N/A'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Section Analytics -->
        <div id="analytics-section" style="display: none;">
            <h2 class="mb-4"><i class="fas fa-chart-line me-2"></i>Analytiques</h2>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="widget">
                        <div class="widget-body">
                            <h5 class="mb-3">Statistiques système</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><strong>PHP Version:</strong> <?php echo $system_info['php_version']; ?></li>
                                        <li class="mb-2"><strong>MySQL Version:</strong> <?php echo $system_info['mysql_version']; ?></li>
                                        <li class="mb-2"><strong>Serveur:</strong> <?php echo $system_info['server_software']; ?></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><strong>Mémoire utilisée:</strong> <?php echo $system_info['memory_usage']; ?></li>
                                        <li class="mb-2"><strong>Utilisateurs en ligne:</strong> <?php echo $stats['today_logins']; ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Modal pour modifier un utilisateur -->
        <div class="modal fade" id="editUserModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: linear-gradient(135deg, #4361ee, #3a0ca3); color: white;">
                        <h5 class="modal-title">Modifier l'utilisateur</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="" id="editUserForm">
                        <input type="hidden" name="user_id" id="editUserId">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nom d'utilisateur *</label>
                                        <input type="text" 
                                               class="form-control form-control-custom" 
                                               name="edit_username" 
                                               id="editUsername"
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Adresse email *</label>
                                        <input type="email" 
                                               class="form-control form-control-custom" 
                                               name="edit_email" 
                                               id="editEmail"
                                               required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Options</label>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="edit_is_admin" 
                                                   id="editIsAdmin">
                                            <label class="form-check-label" for="editIsAdmin">
                                                Administrateur
                                            </label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="edit_verified" 
                                                   id="editVerified">
                                            <label class="form-check-label" for="editVerified">
                                                Compte vérifié
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="edit_newsletter" 
                                                   id="editNewsletter">
                                            <label class="form-check-label" for="editNewsletter">
                                                Newsletter
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" name="edit_user" class="btn btn-gradient">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // ========== INITIALISATION ==========
        document.addEventListener('DOMContentLoaded', function() {
            initCharts();
            initMobileMenu();
            initPasswordStrength();
            initNewsletterForm();
        });
        
        // ========== MOBILE MENU ==========
        function initMobileMenu() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            
            if (window.innerWidth <= 992) {
                mobileMenuBtn.style.display = 'block';
                sidebar.style.transform = 'translateX(-100%)';
                sidebar.style.transition = 'transform 0.3s';
            }
            
            mobileMenuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                if (sidebar.classList.contains('active')) {
                    sidebar.style.transform = 'translateX(0)';
                } else {
                    sidebar.style.transform = 'translateX(-100%)';
                }
            });
            
            window.addEventListener('resize', function() {
                if (window.innerWidth > 992) {
                    mobileMenuBtn.style.display = 'none';
                    sidebar.style.transform = 'translateX(0)';
                } else {
                    mobileMenuBtn.style.display = 'block';
                    if (!sidebar.classList.contains('active')) {
                        sidebar.style.transform = 'translateX(-100%)';
                    }
                }
            });
        }
        
        // ========== GESTION DES SECTIONS ==========
        function showSection(sectionId) {
            const sections = ['dashboard', 'profile', 'security', 'users', 'newsletter', 'analytics'];
            sections.forEach(section => {
                const el = document.getElementById(section + '-section');
                if (el) el.style.display = 'none';
            });
            
            const section = document.getElementById(sectionId + '-section');
            if (section) {
                section.style.display = 'block';
            }
            
            document.querySelectorAll('.nav-link-custom').forEach(link => {
                link.classList.remove('active');
            });
            event.target.classList.add('active');
            
            const titles = {
                'dashboard': 'Dashboard',
                'profile': 'Mon Profil',
                'security': 'Sécurité',
                'users': 'Gestion Utilisateurs',
                'newsletter': 'Newsletter',
                'analytics': 'Analytiques'
            };
            
            const icons = {
                'dashboard': 'fa-tachometer-alt',
                'profile': 'fa-user-circle',
                'security': 'fa-shield-alt',
                'users': 'fa-users',
                'newsletter': 'fa-newspaper',
                'analytics': 'fa-chart-line'
            };
            
            document.getElementById('pageTitle').innerHTML = `
                <i class="fas ${icons[sectionId]} me-2"></i>${titles[sectionId]}
            `;
            
            document.getElementById('breadcrumbCurrent').textContent = titles[sectionId];
            
            if (window.innerWidth <= 992) {
                const sidebar = document.getElementById('sidebar');
                sidebar.style.transform = 'translateX(-100%)';
                sidebar.classList.remove('active');
            }
        }
        
        // ========== GRAPHIQUES ==========
        let activityChart, distributionChart;
        
        function initCharts() {
            const activityCtx = document.getElementById('activityChart');
            if (activityCtx) {
                activityChart = new Chart(activityCtx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode(array_column($last_7_days, 'date')); ?>,
                        datasets: [
                            {
                                label: 'Connexions',
                                data: <?php echo json_encode(array_column($last_7_days, 'logins')); ?>,
                                borderColor: '#4361ee',
                                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Nouveaux utilisateurs',
                                data: <?php echo json_encode(array_column($last_7_days, 'new_users')); ?>,
                                borderColor: '#f72585',
                                backgroundColor: 'rgba(247, 37, 133, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            }
            
            // Graphique de répartition
            const distributionCtx = document.getElementById('distributionChart');
            if (distributionCtx) {
                distributionChart = new Chart(distributionCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Vérifiés', 'Non vérifiés', 'Admins'],
                        datasets: [{
                            data: [
                                <?php echo $stats['verified_users']; ?>,
                                <?php echo $stats['total_users'] - $stats['verified_users']; ?>,
                                <?php echo $stats['admin_users']; ?>
                            ],
                            backgroundColor: [
                                '#51cf66',
                                '#ffd93d',
                                '#ff6b6b'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'right'
                            }
                        },
                        cutout: '70%'
                    }
                });
            }
        }
        
        // ========== GESTION MOT DE PASSE ==========
        function initPasswordStrength() {
            const newPasswordInput = document.getElementById('newPassword');
            const confirmPasswordInput = document.getElementById('confirmPassword');
            
            if (newPasswordInput) {
                newPasswordInput.addEventListener('input', function() {
                    const password = this.value;
                    const strengthBar = document.getElementById('passwordStrength');
                    const hint = document.getElementById('passwordHint');
                    
                    let strength = 0;
                    let hintText = '';
                    
                    if (password.length >= 8) strength += 25;
                    if (/[A-Z]/.test(password)) strength += 25;
                    if (/[0-9]/.test(password)) strength += 25;
                    if (/[^A-Za-z0-9]/.test(password)) strength += 25;
                    
                    strengthBar.style.width = strength + '%';
                    
                    if (strength < 25) {
                        strengthBar.className = 'progress-bar bg-danger';
                        hintText = 'Très faible';
                    } else if (strength < 50) {
                        strengthBar.className = 'progress-bar bg-warning';
                        hintText = 'Faible';
                    } else if (strength < 75) {
                        strengthBar.className = 'progress-bar bg-info';
                        hintText = 'Moyen';
                    } else {
                        strengthBar.className = 'progress-bar bg-success';
                        hintText = 'Fort';
                    }
                    
                    if (hint) hint.textContent = hintText;
                });
            }
            
            if (confirmPasswordInput && newPasswordInput) {
                confirmPasswordInput.addEventListener('input', function() {
                    const newPassword = newPasswordInput.value;
                    const confirmPassword = this.value;
                    
                    if (confirmPassword !== '') {
                        if (newPassword === confirmPassword) {
                            this.classList.remove('is-invalid');
                            this.classList.add('is-valid');
                        } else {
                            this.classList.remove('is-valid');
                            this.classList.add('is-invalid');
                        }
                    } else {
                        this.classList.remove('is-valid', 'is-invalid');
                    }
                });
            }
        }
        
        // ========== NEWSLETTER FORM ==========
        function initNewsletterForm() {
            const sendToSelect = document.getElementById('sendToSelect');
            const recipientCount = document.getElementById('recipientCount');
            const newsletterForm = document.getElementById('newsletterForm');
            
            if (sendToSelect && recipientCount) {
                const counts = {
                    'subscribers': <?php echo $stats['newsletter_subscribers']; ?>,
                    'all': <?php echo $stats['total_users']; ?>,
                    'verified': <?php echo $stats['verified_users']; ?>,
                    'admins': <?php echo $stats['admin_users']; ?>
                };
                
                sendToSelect.addEventListener('change', function() {
                    recipientCount.textContent = counts[this.value];
                });
            }
            
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function(e) {
                    const sendBtn = document.getElementById('sendNewsletterBtn');
                    const sendTo = document.getElementById('sendToSelect').value;
                    const count = counts[sendTo];
                    
                    if (count > 10) {
                        if (!confirm(`Êtes-vous sûr de vouloir envoyer cette newsletter à ${count} personnes ? Cette opération peut prendre quelques minutes.`)) {
                            e.preventDefault();
                            return false;
                        }
                    }
                    
                    if (sendBtn) {
                        sendBtn.disabled = true;
                        sendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi en cours...';
                    }
                });
            }
        }
        
        // ========== GESTION UTILISATEURS ==========
        function loadUserData(user) {
            document.getElementById('editUserId').value = user.id;
            document.getElementById('editUsername').value = user.username;
            document.getElementById('editEmail').value = user.email;
            document.getElementById('editIsAdmin').checked = user.is_admin == 1;
            document.getElementById('editVerified').checked = user.verified == 1;
            document.getElementById('editNewsletter').checked = user.newsletter_subscribed == 1;
        }
        
        // Recherche d'utilisateurs
        const searchInput = document.getElementById('searchUsers');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#usersTable tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }
        
        // ========== CONFIRMATION FORMULAIRE ==========
        document.querySelectorAll('form').forEach(form => {
            if (form.id !== 'newsletterForm') {
                form.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('[type="submit"]');
                    if (submitBtn && submitBtn.textContent.includes('Supprimer')) {
                        if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
                            e.preventDefault();
                            return false;
                        }
                    }
                    
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Traitement...';
                    }
                });
            }
        });
    </script>
</body>
</html>