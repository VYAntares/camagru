<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Very small SMTP client, built only with PHP standard functions.
 * Settings come from .env: SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASSWORD,
 * SMTP_SECURE ("tls" for STARTTLS) and MAIL_FROM.
 */
final class Mailer
{
    /** @var resource */
    private $socket;

    /** Send a plain text email. Returns false if it failed (the error is logged). */
    public static function send(string $to, string $subject, string $body): bool
    {
        try {
            (new self())->deliver($to, $subject, $body);
            return true;
        } catch (RuntimeException $e) {
            error_log('Mail error: ' . $e->getMessage());
            return false;
        }
    }

    /** Talks to the SMTP server step by step to send one email. Throws an error if a step fails. */
    private function deliver(string $to, string $subject, string $body): void
    {
        $host = env('SMTP_HOST', 'mailpit');
        $port = (int) env('SMTP_PORT', '1025');
        $from = env('MAIL_FROM', 'no-reply@camagru.local');

        // Stop header injection: no new lines in addresses or subject.
        foreach ([$to, $from, $subject] as $value) {
            if (preg_match('/[\r\n]/', $value)) {
                throw new RuntimeException('Bad character in mail header.');
            }
        }

        $socket = @stream_socket_client("tcp://$host:$port", $errno, $errstr, 10);
        if ($socket === false) {
            throw new RuntimeException("Cannot connect to $host:$port ($errstr).");
        }
        $this->socket = $socket;
        stream_set_timeout($this->socket, 10);

        try {
            $this->expect(220);
            $this->command('EHLO camagru', 250);

            if (env('SMTP_SECURE') === 'tls') {
                $this->command('STARTTLS', 220);
                if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new RuntimeException('STARTTLS failed.');
                }
                $this->command('EHLO camagru', 250);
            }

            $user = env('SMTP_USER');
            if ($user !== '') {
                $this->command('AUTH LOGIN', 334);
                $this->command(base64_encode($user), 334);
                $this->command(base64_encode(env('SMTP_PASSWORD')), 235);
            }

            $this->command("MAIL FROM:<$from>", 250);
            $this->command("RCPT TO:<$to>", 250);
            $this->command('DATA', 354);

            $headers = [
                'Date: ' . date('r'),
                "From: Camagru <$from>",
                "To: <$to>",
                'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $message = implode("\r\n", $headers) . "\r\n\r\n"
                . chunk_split(base64_encode($body), 76, "\r\n");

            fwrite($this->socket, $message . ".\r\n");
            $this->expect(250);
            $this->command('QUIT', 221);
        } finally {
            fclose($this->socket);
        }
    }

    /** Sends one SMTP line and checks the answer code. */
    private function command(string $line, int $code): void
    {
        fwrite($this->socket, $line . "\r\n");
        $this->expect($code);
    }

    /** Read the server answer (it can have many lines) and check the code. */
    private function expect(int $code): void
    {
        $answer = '';
        while (($line = fgets($this->socket, 515)) !== false) {
            $answer .= $line;
            // The last line has a space after the code: "250 OK".
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        if ((int) substr($answer, 0, 3) !== $code) {
            throw new RuntimeException("SMTP: expected $code, got: " . trim($answer));
        }
    }
}
