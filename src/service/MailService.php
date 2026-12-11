<?php

declare(strict_types=1);

namespace App\Service;

use RuntimeException;

/**
 * Service d'envoi réel d'e-mails via SMTP (STARTTLS / SSL).
 */
class MailService
{
    private string $expediteur;
    private string $hoteSmtp;
    private int $portSmtp;
    private string $utilisateurSmtp;
    private string $motDePasseSmtp;
    private bool $utiliserSslDirect;

    public function __construct(
        ?string $expediteur = null,
        ?string $hoteSmtp = null,
        ?int $portSmtp = null,
        ?string $utilisateurSmtp = null,
        ?string $motDePasseSmtp = null,
        ?bool $utiliserSslDirect = null
    ) {
        $this->expediteur = $expediteur
            ?? (getenv('SMTP_FROM') ?: 'onesimengakossoibara@gmail.com');
        $this->hoteSmtp = $hoteSmtp
            ?? (getenv('SMTP_HOST') ?: 'smtp.gmail.com');
        $this->portSmtp = $portSmtp
            ?? (int) (getenv('SMTP_PORT') ?: 587);
        $this->utilisateurSmtp = $utilisateurSmtp
            ?? (getenv('SMTP_USER') ?: 'onesimengakossoibara@gmail.com');
        $this->motDePasseSmtp = $motDePasseSmtp
            ?? (getenv('SMTP_PASS') ?: '');
        $this->utiliserSslDirect = $utiliserSslDirect
            ?? ($this->portSmtp === 465);
    }

    /**
     * Envoie le lien de réinitialisation de mot de passe au destinataire.
     */
    public function envoyerLienReinitialisation(string $destinataire, string $lien): bool
    {
        $sujet = 'Réinitialisation de votre mot de passe - GHD';
        $corpsTexte = "Bonjour,\n\n"
            . "Vous avez demandé la réinitialisation de votre mot de passe pour votre compte GHD.\n"
            . "Cliquez sur le lien suivant (valable 30 minutes) :\n"
            . $lien . "\n\n"
            . "Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail.";

        try {
            $this->envoyerViaSmtp($destinataire, $sujet, $corpsTexte);
            return true;
        } catch (RuntimeException $e) {
            error_log('[MailService] Échec envoi SMTP : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Établit la connexion SMTP et transmet le message.
     */
    private function envoyerViaSmtp(string $destinataire, string $sujet, string $corps): void
    {
        if ($this->utilisateurSmtp === '' || $this->motDePasseSmtp === '') {
            throw new RuntimeException('Identifiants SMTP (SMTP_USER / SMTP_PASS) manquants.');
        }

        $transport = $this->utiliserSslDirect
            ? "ssl://{$this->hoteSmtp}:{$this->portSmtp}"
            : "tcp://{$this->hoteSmtp}:{$this->portSmtp}";

        $contexte = stream_context_create([
            'ssl' => [
                'verify_peer'       => true,
                'verify_peer_name'  => true,
                'allow_self_signed' => false,
            ],
        ]);

        $connexion = @stream_socket_client(
            $transport,
            $errno,
            $errstr,
            15,
            STREAM_CLIENT_CONNECT,
            $contexte
        );

        if ($connexion === false) {
            throw new RuntimeException("Connexion SMTP impossible ({$errno}) : {$errstr}");
        }

        stream_set_timeout($connexion, 15);

        try {
            $this->lireReponse($connexion, [220]);
            $this->commande($connexion, 'EHLO localhost', [250]);

            if (!$this->utiliserSslDirect) {
                $this->commande($connexion, 'STARTTLS', [220]);
                $cryptoOk = @stream_socket_enable_crypto(
                    $connexion,
                    true,
                    STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT
                );
                if ($cryptoOk !== true) {
                    throw new RuntimeException('Échec de la négociation STARTTLS.');
                }
                $this->commande($connexion, 'EHLO localhost', [250]);
            }

            $this->commande($connexion, 'AUTH LOGIN', [334]);
            $this->commande($connexion, base64_encode($this->utilisateurSmtp), [334]);
            $this->commande($connexion, base64_encode($this->motDePasseSmtp), [235]);

            $this->commande($connexion, 'MAIL FROM:<' . $this->expediteur . '>', [250]);
            $this->commande($connexion, 'RCPT TO:<' . $destinataire . '>', [250, 251]);
            $this->commande($connexion, 'DATA', [354]);

            $entetes = [
                'From: GHD <' . $this->expediteur . '>',
                'To: <' . $destinataire . '>',
                'Subject: =?UTF-8?B?' . base64_encode($sujet) . '?=',
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: 8bit',
            ];

            $messageNormalise = preg_replace("/\r\n|\r|\n/", "\r\n", $corps) ?? $corps;
            $messageNormalise = preg_replace('/^\./m', '..', $messageNormalise) ?? $messageNormalise;

            $donnees = implode("\r\n", $entetes) . "\r\n\r\n" . $messageNormalise . "\r\n.";
            fwrite($connexion, $donnees . "\r\n");
            $this->lireReponse($connexion, [250]);

            $this->commande($connexion, 'QUIT', [221]);
        } finally {
            fclose($connexion);
        }
    }

    /**
     * Envoie une commande SMTP et vérifie le code retour.
     *
     * @param resource $connexion
     * @param array<int, int> $codesAttendus
     */
    private function commande($connexion, string $commande, array $codesAttendus): string
    {
        fwrite($connexion, $commande . "\r\n");
        return $this->lireReponse($connexion, $codesAttendus);
    }

    /**
     * Lit la réponse multiligne du serveur SMTP et vérifie le code HTTP/SMTP.
     *
     * @param resource $connexion
     * @param array<int, int> $codesAttendus
     */
    private function lireReponse($connexion, array $codesAttendus): string
    {
        $reponse = '';
        while (($ligne = fgets($connexion, 515)) !== false) {
            $reponse .= $ligne;
            if (strlen($ligne) >= 4 && $ligne[3] === ' ') {
                break;
            }
        }

        $code = (int) substr($reponse, 0, 3);
        if (!in_array($code, $codesAttendus, true)) {
            throw new RuntimeException('Réponse SMTP inattendue : ' . trim($reponse));
        }

        return $reponse;
    }
}