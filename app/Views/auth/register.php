<h2>Inscription</h2>
<?php if (!empty($error)): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
<form method="post">
    <label>Nom<br><input name="name" required></label><br>
    <label>Email<br><input name="email" type="email" required></label><br>
    <label>Mot de passe<br><input name="password" type="password" required></label><br>
    <button>Créer un compte</button>
</form>
