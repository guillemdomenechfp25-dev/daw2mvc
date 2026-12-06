<h1>Error <?= (int) $errorCode ?></h1>
<p><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
<p><a href="index.php?controller=home&action=index">Volver al inicio</a></p>