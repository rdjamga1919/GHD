<?php
$echapperContact = static fn (string $valeur): string =>
htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>

<section class="card">
    <h1><?= $echapperContact($pageTitle) ?></h1>

    <?php if ($confirmationContact): ?>
        <p role="status">Ton message a été envoyé.</p>
    <?php endif; ?>

    <?php if ($erreurContact !== ''): ?>
        <p role="alert"><?= $echapperContact($erreurContact) ?></p>
    <?php endif; ?>

    <p>Ton message sera transmis par e-mail. Le destinataire pourra répondre à l’adresse associée à ton compte.</p>

    <form method="post" action="<?= $echapperContact($urlContact) ?>">
        <input type="hidden" name="csrf_contact" value="<?= $echapperContact($csrfContact) ?>">

        <p>
            <label for="contact-sujet">Objet</label>
            <input id="contact-sujet" name="sujet" type="text" class="form-control"
                   maxlength="150" required value="<?= $echapperContact($sujetContact) ?>">
        </p>

        <p>
            <label for="contact-message">Message</label>
            <textarea id="contact-message" name="message" class="form-control"
                      rows="7" maxlength="3000" required><?= $echapperContact($messageContact) ?></textarea>
        </p>

        <button type="submit" class="btn">Envoyer</button>
        <a href="<?= $echapperContact($urlRetour) ?>" class="btn btn-secondary">Retour</a>
    </form>
</section>