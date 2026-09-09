<h2>Connexion</h2>
<?php if (!empty($error)): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
<form method="post">
    <label>Email<br><input name="email" type="email" required></label><br>
    <label>Mot de passe<br><input name="password" type="password" required></label><br>
    <button>Se connecter</button>
</form>
