<?php
namespace FixSense;

class Mailer
{
    /** @var array */
    private $config = [];
    /** @var bool */
    private $available = false;

    public function __construct($config)
    {
        $this->config = is_array($config) ? $config : [];
        $this->available = $this->boot();
    }

    public function isAvailable()
    {
        return $this->available && (($this->config['driver'] ?? 'smtp') === 'smtp');
    }

    private function boot()
    {
        // Try composer autoload first
        $vendor = __DIR__ . '/../vendor/autoload.php';
        if (file_exists($vendor)) {
            require_once $vendor;
        } else {
            // Try manual includes (if user uploaded PHPMailer src manually)
            $base = __DIR__ . '/../vendor/phpmailer/src';
            $files = [
                $base . '/Exception.php',
                $base . '/PHPMailer.php',
                $base . '/SMTP.php',
            ];
            $allPresent = true;
            foreach ($files as $f) {
                if (!file_exists($f)) { $allPresent = false; break; }
            }
            if ($allPresent) {
                require_once $files[0];
                require_once $files[1];
                require_once $files[2];
            }
        }

        return class_exists('PHPMailer\\PHPMailer\\PHPMailer');
    }

    public function sendHtml($toEmail, $toName, $subject, $html, $replyTo = null)
    {
        if (!$this->isAvailable()) {
            return ['success' => false, 'message' => 'SMTP not available'];
        }

        $class = '\\PHPMailer\\PHPMailer\\PHPMailer';
        $mail = new $class(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $this->config['host'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->config['username'] ?? '';
            $mail->Password   = $this->config['password'] ?? '';
            $enc = strtolower($this->config['encryption'] ?? 'ssl');
            if ($enc === 'ssl') {
                // Use string literals for broad compatibility
                $mail->SMTPSecure = 'ssl';
                $mail->Port       = (int)($this->config['port'] ?? 465);
            } else {
                $mail->SMTPSecure = 'tls';
                $mail->Port       = (int)($this->config['port'] ?? 587);
            }

            $fromEmail = $this->config['from_email'] ?? ($this->config['username'] ?? 'noreply@localhost');
            $fromName  = $this->config['from_name']  ?? 'FixSense';

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($toEmail, $toName ?: $toEmail);
            if (!empty($replyTo)) {
                $mail->addReplyTo($replyTo);
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $html;
            $mail->AltBody = strip_tags(html_entity_decode($html));

            $mail->send();
            return ['success' => true];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
