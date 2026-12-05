<?php
/** Envoi d'e-mails. Chaque message est aussi écrit dans storage/mail.log (utile en local sans SMTP). */
class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $from = config('app.mail_from');
        $headers = "From: " . config('app.name') . " <$from>\r\nContent-Type: text/plain; charset=UTF-8";
        $ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
        $log = '[' . date('Y-m-d H:i:s') . "] To: $to | $subject | " . ($ok ? 'envoyé' : 'non envoyé (SMTP absent ?)') . "\n$body\n---\n";
        @file_put_contents(ROOT . '/storage/mail.log', $log, FILE_APPEND);
        return $ok;
    }
}
