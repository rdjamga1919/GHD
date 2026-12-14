<?php

require_once __DIR__ . '/../service/MailService.php';

$_SESSION['contact_secret'] ??= bin2hex(random_bytes(32));
$csrfContact = hash_hmac('sha256', $urlContact, $_SESSION['contact_secret']);

$sujetContact = '';
$messageContact = '';
$erreurContact = '';
$confirmationContact = ($_SESSION['contact_confirmation'] ?? null) === $urlContact;

if ($confirmationContact) {
    unset($_SESSION['contact_confirmation']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_contact'] ?? '';
    $sujetContact = is_string($_POST['sujet'] ?? null) ? trim($_POST['sujet']) : '';
    $messageContact = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';

    if (!is_string($token) || !hash_equals($csrfContact, $token)) {
        http_response_code(403);
        $erreurContact = 'Le formulaire a expiré. Recharge la page et réessaie.';
    } elseif (
        $sujetContact === '' || !mb_check_encoding($sujetContact, 'UTF-8')
        || mb_strlen($sujetContact, 'UTF-8') > 150
        || strpbrk($sujetContact, "\r\n") !== false
    ) {
        $erreurContact = 'Saisis un objet entre 1 et 150 caractères, sur une seule ligne.';
    } elseif (
        $messageContact === '' || !mb_check_encoding($messageContact, 'UTF-8')
        || mb_strlen($messageContact, 'UTF-8') > 3000
    ) {
        $erreurContact = 'Saisis un message entre 1 et 3 000 caractères.';
    } else {
        $idExpediteur = (int) $_SESSION['utilisateur_id'];
        $expediteur = (new UtilisateurRepository())->findById($idExpediteur);
        $maintenant = time();
        $tentatives = array_filter(
            $_SESSION['contact_tentatives'][$idExpediteur] ?? [],
            static fn (int $date): bool => $date > $maintenant - 600
        );

        if ($expediteur === null || !$expediteur->estActif()) {
            http_response_code(403);
            $erreurContact = 'Ton compte ne peut pas envoyer de message.';
        } elseif (!filter_var($adresseDestinataire, FILTER_VALIDATE_EMAIL)) {
            $erreurContact = 'Ce destinataire est momentanément indisponible.';
        } elseif (count($tentatives) >= 5) {
            http_response_code(429);
            $erreurContact = 'Tu as atteint la limite de 5 envois sur 10 minutes.';
        } else {
            $tentatives[] = $maintenant;
            $_SESSION['contact_tentatives'][$idExpediteur] = $tentatives;

            $nomExpediteur = $expediteur->getPrenom() . ' ' . $expediteur->getNom();
            $contenuTexte = "Message de $nomExpediteur\n\n$messageContact";
            $contenuHtml = nl2br(htmlspecialchars(
                $contenuTexte,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ));

            try {
                $envoye = (new MailService())->envoyer(
                    $adresseDestinataire,
                    $prefixeSujet . $sujetContact,
                    $contenuHtml,
                    $contenuTexte,
                    $expediteur->getEmail()
                );
            } catch (RuntimeException $exception) {
                error_log('[GHD][Contact] Service e-mail indisponible.');
                $envoye = false;
            }

            if ($envoye) {
                $_SESSION['contact_confirmation'] = $urlContact;
                header('Location: ' . $urlContact, true, 303);
                exit;
            }

            $erreurContact = MailService::MESSAGE_ERREUR;
        }
    }
}