<h2>Classement Top 10</h2>
<table class="leaderboard">
    <tr><th>Rang</th><th>Joueur</th><th>Paires</th><th>Coups</th><th>Score</th><th>Date</th></tr>
    <?php foreach (($top ?? []) as $i => $row): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($row['name'] ?? 'Anonyme') ?></td>
            <td><?= htmlspecialchars($row['pairs']) ?></td>
            <td><?= htmlspecialchars($row['moves']) ?></td>
            <td><?= htmlspecialchars(round($row['score'],2)) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
