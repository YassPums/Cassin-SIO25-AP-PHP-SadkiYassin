<h1>Liste des classes</h1>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom de la classe</th>
            <th>Année scolaire</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($classes as $classe): ?>
            <tr>
                <td><?= htmlspecialchars((string) $classe['idClasse'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($classe['nomClasse'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($classe['anneeScolaire'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
