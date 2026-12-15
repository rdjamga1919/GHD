<?php
// Ancienne URL conservée pour les redirections existantes : la page de détail
// unique est désormais public/evenement.php.
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
header('Location: ' . ($id !== false && $id !== null && $id > 0 ? 'evenement.php?id=' . $id : 'evenements.php'), true, 301);
exit;