<h2>Profil de <?=htmlspecialchars($user['name'])?></h2>
<p>Email: <?=htmlspecialchars($user['email'])?></p>
<h3>Historique</h3>
<?php if (empty($scores)): ?>
    <p>Aucun score encore.</p>
<?php else: ?>
    <table>
        <tr><th>Paires</th><th>Coups</th><th>Score</th><th>Date</th></tr>
        <?php foreach ($scores as $s): ?>
            <tr>
                <td><?=htmlspecialchars($s['pairs'])?></td>
                <td><?=htmlspecialchars($s['moves'])?></td>
                <td><?=htmlspecialchars(round($s['score'],2))?></td>
                <td><?=htmlspecialchars($s['created_at'])?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
