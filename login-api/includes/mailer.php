<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/../src/PHPMailer.php';
require_once __DIR__ . '/../src/SMTP.php';
require_once __DIR__ . '/../src/Exception.php';

class Mailer {
    private $mail;
    private $config;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->loadConfig();
        $this->configure();
    }
    
    private function loadConfig() {

        $this->config = [
            'host' => defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com',
            'username' => defined('SMTP_USER') ? SMTP_USER : 'votre_email@gmail.com',
            'password' => defined('SMTP_PASS') ? SMTP_PASS : 'votre_mot_de_passe',
            'port' => defined('SMTP_PORT') ? SMTP_PORT : 587,
            'secure' => defined('SMTP_SECURE') ? SMTP_SECURE : 'tls',
            'from' => defined('SMTP_FROM') ? SMTP_FROM : 'no-reply@votresite.com',
            'from_name' => defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'SecureAuth',
            'timeout' => 30,
            'debug' => false
        ];
    }
    
    private function configure() {
        try {

            $this->mail->isSMTP();
            $this->mail->Host = $this->config['host'];
            $this->mail->SMTPAuth = true;
            $this->mail->Username = $this->config['username'];
            $this->mail->Password = $this->config['password'];
            
            if ($this->config['secure'] === 'tls') {
                $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($this->config['secure'] === 'ssl') {
                $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }
            
            $this->mail->Port = $this->config['port'];
            $this->mail->CharSet = 'UTF-8';
            $this->mail->Timeout = $this->config['timeout'];
            
            if ($this->config['debug']) {
                $this->mail->SMTPDebug = SMTP::DEBUG_SERVER;
            }
            
            $this->mail->setFrom($this->config['from'], $this->config['from_name']);
            $this->mail->addReplyTo($this->config['from'], $this->config['from_name']);
            
            $this->mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];
            
        } catch (Exception $e) {
            error_log("Erreur configuration PHPMailer: " . $e->getMessage());
            throw $e;
        }
    }

    //envoie un email custom avec sujet et message donnés
    public function sendCustomEmail($to, $subject, $message) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            
            $this->mail->Subject = $subject;
            $this->mail->isHTML(true);
            
            $htmlContent = '
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>' . htmlspecialchars($subject) . '</title>
                <style>
                    body { 
                        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                        line-height: 1.6; 
                        color: #333; 
                        margin: 0;
                        padding: 20px;
                        background: #f5f5f5;
                    }
                    .container { 
                        max-width: 600px; 
                        margin: 0 auto; 
                        background: white; 
                        border-radius: 15px; 
                        overflow: hidden; 
                        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                    }
                    .header { 
                        background: linear-gradient(135deg, #4361ee, #7209b7); 
                        padding: 30px; 
                        text-align: center; 
                        color: white; 
                    }
                    .content { 
                        padding: 40px; 
                    }
                    .footer { 
                        background: #f8f9fa; 
                        padding: 20px; 
                        text-align: center; 
                        color: #666; 
                        font-size: 12px; 
                        border-top: 1px solid #e9ecef; 
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <h1 style="margin: 0; font-size: 24px;">SecureAuth</h1>
                    </div>
                    <div class="content">
                        ' . $message . '
                    </div>
                    <div class="footer">
                        <p>© ' . date('Y') . ' SecureAuth. Tous droits réservés.</p>
                        <p>Cet email vous a été envoyé automatiquement.</p>
                    </div>
                </div>
            </body>
            </html>';
            
            $this->mail->Body = $htmlContent;
            $this->mail->AltBody = strip_tags($message);
            
            return $this->mail->send();
            
        } catch (Exception $e) {
            error_log("Erreur sendCustomEmail: " . $e->getMessage());
            return false;
        }
    }

    //envoie un email de confirmation de réinitialisation de mot de passe
    public function sendConfirmationEmail($to, $details) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            
            $this->mail->Subject = 'Confirmation de réinitialisation de mot de passe';
            $this->mail->isHTML(true);
            
            $this->mail->Body = $this->getConfirmationTemplate($details);
            $this->mail->AltBody = "Votre mot de passe a été réinitialisé avec succès.\n\n"
                                . "Date: " . date('d/m/Y H:i') . "\n"
                                . "IP: " . ($details['ip'] ?? 'Inconnue') . "\n\n"
                                . "Si ce n'était pas vous, contactez-nous immédiatement.";
            
            return $this->mail->send();
            
        } catch (Exception $e) {
            error_log("Erreur sendConfirmationEmail: " . $e->getMessage());
            return false;
        }
    }

    //envoie un email de confirmation de réinitialisation de mot de passe function getConfirmationTemplate
    private function getConfirmationTemplate($details) {
        return '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Confirmation de réinitialisation</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { text-align: center; margin-bottom: 30px; }
                .success-icon { color: #2ecc71; font-size: 48px; margin: 20px 0; }
                .info-box { background: #f8f9fa; border-left: 4px solid #3498db; padding: 15px; margin: 20px 0; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <div class="success-icon">✅</div>
                    <h1 style="color: #2ecc71;">Réinitialisation confirmée</h1>
                </div>
                
                <p>Bonjour ' . htmlspecialchars($details['email'] ?? '') . ',</p>
                <p>Le mot de passe de votre compte SecureAuth a été réinitialisé avec succès.</p>
                
                <div class="info-box">
                    <p><strong>📅 Date :</strong> ' . date('d/m/Y H:i') . '</p>
                    <p><strong>🌐 IP :</strong> ' . ($details['ip'] ?? 'Inconnue') . '</p>
                    <p><strong>🕒 Heure :</strong> ' . date('H:i:s') . '</p>
                </div>
                
                <p><strong>🔐 Sécurité :</strong> Si vous n\'êtes pas à l\'origine de cette modification, veuillez :</p>
                <ol>
                    <li>Changer immédiatement votre mot de passe</li>
                    <li>Vérifier l\'activité récente de votre compte</li>
                    <li>Nous contacter si vous suspectez une activité suspecte</li>
                </ol>
                
                <p>Pour toute question, contactez notre support.</p>
                
                <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                    <p style="color: #666; font-size: 12px;">Cet email vous a été envoyé automatiquement par SecureAuth.</p>
                </div>
            </div>
        </body>
        </html>';
    }


    //envoie une newsletter avec sujet et contenu donnés
    public function sendNewsletter($to, $subject, $content) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            
            $this->mail->Subject = $subject;
            $this->mail->isHTML(true);
            
            $htmlContent = '
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>' . htmlspecialchars($subject) . '</title>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #4361ee, #7209b7); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                    .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                    .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <h1>📧 SecureAuth Newsletter</h1>
                    </div>
                    <div class="content">' . nl2br($content) . '</div>
                    <div class="footer">
                        <p>© ' . date('Y') . ' SecureAuth. Tous droits réservés.</p>
                        <p>Cet email vous a été envoyé car vous êtes abonné à notre newsletter.</p>
                        <p><a href="' . (defined('SITE_URL') ? SITE_URL : 'http://localhost') . '/login-api/unsubscribe.php">Se désabonner</a></p>
                    </div>
                </div>
            </body>
            </html>';
            
            $this->mail->Body = $htmlContent;
            $this->mail->AltBody = strip_tags($content);
            
            return $this->mail->send();
            
        } catch (Exception $e) {
            error_log("Erreur envoi newsletter: " . $e->getMessage());
            return false;
        }
    }
    
    //envoie un email de vérification avec code de vérification pour le visieurs 
    public function sendVerificationEmail($to, $code) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            
            $this->mail->Subject = 'Vérification de votre compte SecureAuth';
            $this->mail->isHTML(true);
            
            $verificationLink = (defined('SITE_URL') ? SITE_URL : 'http://localhost') . "/login-api/verify_code.php?email=" . urlencode($to) . "&code=" . $code;
            
            $this->mail->Body = $this->getVerificationTemplate($to, $code, $verificationLink);
            $this->mail->AltBody = "Votre code de vérification SecureAuth est : $code\n\n"
                                 . "Rendez-vous sur : $verificationLink pour valider votre compte.\n\n"
                                 . "Ce code est valable 24 heures.\n\n"
                                 . "Si vous n'avez pas créé ce compte, ignorez cet email.";
            
            $this->mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur envoi verification: " . $e->getMessage());
            return false;
        }
    }
    
    //envoie un email de réinitialisation de mot de passe avec token
    public function sendPasswordResetEmail($to, $token) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to);
            
            $resetLink = (defined('SITE_URL') ? SITE_URL : 'http://localhost') . "/login-api/reset_password.php?token=" . $token;
            
            $this->mail->Subject = 'Réinitialisation de votre mot de passe SecureAuth';
            $this->mail->isHTML(true);
            
            $this->mail->Body = $this->getPasswordResetTemplate($to, $resetLink);
            $this->mail->AltBody = "Pour réinitialiser votre mot de passe, cliquez sur ce lien : $resetLink\n\n"
                                 . "Ce lien est valable 1 heure.\n\n"
                                 . "Si vous n'avez pas demandé de réinitialisation, ignorez cet email.";
            
            $this->mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur envoi reset: " . $e->getMessage());
            return false;
        }
    }
    
    //envoie un email de vérification avec code de vérification pour le visieurs
    private function getVerificationTemplate($email, $code, $link) {
        $expiry = date('H:i', strtotime('+24 hours'));
        
        return '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Vérification de compte</title>
            <style>
                body { 
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    margin: 0;
                    padding: 20px;
                    min-height: 100vh;
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    background: white; 
                    border-radius: 20px; 
                    overflow: hidden; 
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                }
                .header { 
                    background: linear-gradient(135deg, #4361ee, #7209b7); 
                    padding: 40px 30px; 
                    text-align: center; 
                    color: white; 
                }
                .header h1 { 
                    margin: 0; 
                    font-size: 28px; 
                    font-weight: 600;
                }
                .body { 
                    padding: 40px; 
                    color: #333;
                }
                .code-box { 
                    background: linear-gradient(135deg, #f8f9fa, #e9ecef); 
                    border: 3px dashed #4361ee; 
                    border-radius: 15px; 
                    padding: 40px 30px; 
                    text-align: center; 
                    margin: 30px 0; 
                }
                .verification-code { 
                    font-size: 56px; 
                    font-weight: bold; 
                    color: #4361ee; 
                    letter-spacing: 12px; 
                    font-family: "Courier New", monospace; 
                    margin: 20px 0; 
                    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
                }
                .button { 
                    display: inline-block; 
                    background: linear-gradient(135deg, #4361ee, #7209b7); 
                    color: white; 
                    text-decoration: none; 
                    padding: 18px 40px; 
                    border-radius: 50px; 
                    font-weight: 600; 
                    font-size: 16px; 
                    margin: 25px 0; 
                    transition: all 0.3s ease;
                    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
                }
                .button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 20px rgba(67, 97, 238, 0.6);
                }
                .footer { 
                    background: #f8f9fa; 
                    padding: 25px; 
                    text-align: center; 
                    color: #666; 
                    font-size: 14px; 
                    border-top: 1px solid #e9ecef; 
                }
                .info-box {
                    background: #e8f4fd;
                    border-left: 4px solid #3498db;
                    padding: 15px;
                    border-radius: 8px;
                    margin: 20px 0;
                }
                .info-box p {
                    margin: 5px 0;
                    font-size: 14px;
                }
                .expiry-notice {
                    color: #e74c3c;
                    font-weight: 600;
                    font-size: 14px;
                    margin-top: 10px;
                }
                @media (max-width: 480px) {
                    .body { padding: 25px; }
                    .verification-code { font-size: 42px; letter-spacing: 8px; }
                    .code-box { padding: 30px 20px; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🔐 Vérification de votre compte</h1>
                    <p style="opacity: 0.9; margin-top: 10px;">SecureAuth - Authentification Sécurisée</p>
                </div>
                
                <div class="body">
                    <p>Bonjour,</p>
                    <p>Merci de vous être inscrit sur <strong>SecureAuth</strong>. Pour compléter votre inscription et accéder à toutes les fonctionnalités, veuillez utiliser le code de vérification ci-dessous :</p>
                    
                    <div class="code-box">
                        <p style="margin-bottom: 15px; color: #666;">Votre code de vérification :</p>
                        <div class="verification-code">' . $code . '</div>
                        <p style="color: #666; font-size: 14px;">Ce code est à usage unique</p>
                    </div>
                    
                    <div class="info-box">
                        <p><strong>📧 Destinataire :</strong> ' . htmlspecialchars($email) . '</p>
                        <p><strong>⏱️ Validité :</strong> 24 heures (jusqu\'à ' . $expiry . ')</p>
                        <p><strong>🔄 Tentatives restantes :</strong> 3</p>
                    </div>
                    
                    <div style="text-align: center;">
                        <a href="' . $link . '" class="button">✅ Vérifier mon compte maintenant</a>
                    </div>
                    
                    <p style="margin-top: 25px;">Vous pouvez également copier ce lien :</p>
                    <p style="background: #f8f9fa; padding: 12px; border-radius: 8px; word-break: break-all; font-size: 14px;">
                        <a href="' . $link . '" style="color: #4361ee;">' . $link . '</a>
                    </p>
                    
                    <div class="expiry-notice">
                        ⚠️ Pour des raisons de sécurité, ce code expirera automatiquement après 24 heures.
                    </div>
                    
                    <p style="color: #666; font-size: 14px; margin-top: 30px;">
                        <strong>Note importante :</strong> Si vous n\'avez pas créé de compte sur SecureAuth, veuillez ignorer cet email.
                        Votre adresse email sera automatiquement supprimée de notre base de données.
                    </p>
                </div>
                
                <div class="footer">
                    <p>© ' . date('Y') . ' SecureAuth. Tous droits réservés.</p>
                    <p style="font-size: 12px; margin-top: 10px; opacity: 0.8;">
                        Cet email a été envoyé automatiquement. Merci de ne pas y répondre.
                    </p>
                </div>
            </div>
        </body>
        </html>';
    }
    
    //fonction pour les passwords reset envoyer
    private function getPasswordResetTemplate($email, $link) {
        $expiry = date('H:i', strtotime('+1 hour'));
        
        return '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Réinitialisation du mot de passe</title>
            <style>
                body { 
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    margin: 0;
                    padding: 20px;
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    background: white; 
                    border-radius: 20px; 
                    overflow: hidden; 
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                }
                .header { 
                    background: linear-gradient(135deg, #e74c3c, #c0392b); 
                    padding: 40px 30px; 
                    text-align: center; 
                    color: white; 
                }
                .header h1 { 
                    margin: 0; 
                    font-size: 28px; 
                    font-weight: 600;
                }
                .body { 
                    padding: 40px; 
                    color: #333;
                }
                .button { 
                    display: inline-block; 
                    background: linear-gradient(135deg, #e74c3c, #c0392b); 
                    color: white; 
                    text-decoration: none; 
                    padding: 18px 40px; 
                    border-radius: 50px; 
                    font-weight: 600; 
                    font-size: 16px; 
                    margin: 25px 0; 
                    transition: all 0.3s ease;
                    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
                }
                .button:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 20px rgba(231, 76, 60, 0.6);
                }
                .warning-box {
                    background: #fdf2e9;
                    border-left: 4px solid #e67e22;
                    padding: 15px;
                    border-radius: 8px;
                    margin: 20px 0;
                }
                .expiry-notice {
                    color: #e74c3c;
                    font-weight: 600;
                    font-size: 15px;
                    margin: 20px 0;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🔒 Réinitialisation de mot de passe</h1>
                </div>
                
                <div class="body">
                    <p>Bonjour,</p>
                    <p>Nous avons reçu une demande de réinitialisation de mot de passe pour votre compte SecureAuth.</p>
                    
                    <div style="text-align: center;">
                        <a href="' . $link . '" class="button">🔑 Réinitialiser mon mot de passe</a>
                    </div>
                    
                    <p>Ou copiez ce lien dans votre navigateur :</p>
                    <p style="background: #f8f9fa; padding: 12px; border-radius: 8px; word-break: break-all; font-size: 14px;">
                        <a href="' . $link . '" style="color: #e74c3c;">' . $link . '</a>
                    </p>
                    
                    <div class="warning-box">
                        <p><strong>⚠️ Important :</strong></p>
                        <p>• Ce lien est unique et à usage unique</p>
                        <p>• Il expirera à ' . $expiry . ' (dans 1 heure)</p>
                        <p>• Ne partagez jamais ce lien avec personne</p>
                    </div>
                    
                    <div class="expiry-notice">
                        ⏰ Action requise : Cliquez sur le lien ci-dessus avant expiration
                    </div>
                    
                    <p>Si vous n\'êtes pas à l\'origine de cette demande, ignorez simplement cet email. Votre mot de passe restera inchangé.</p>
                    
                    <p style="color: #666; font-size: 14px; margin-top: 30px;">
                        <strong>Sécurité :</strong> Pour protéger votre compte, nous vous recommandons de :
                    </p>
                    <ul style="color: #666; font-size: 14px;">
                        <li>Utiliser un mot de passe unique et fort</li>
                        <li>Activer l\'authentification à deux facteurs</li>
                        <li>Vérifier régulièrement votre activité de connexion</li>
                    </ul>
                </div>
                
                <div class="footer" style="background: #f8f9fa; padding: 25px; text-align: center; color: #666; border-top: 1px solid #e9ecef;">
                    <p>© ' . date('Y') . ' SecureAuth. Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>';
    }
    
    //teste la connexion SMTP
    public function testConnection() {
        try {
            $this->mail->smtpConnect();
            return true;
        } catch (Exception $e) {
            error_log("SMTP Connection Test Failed: " . $e->getMessage());
            return false;
        }
    }
}
?>