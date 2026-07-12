<div class="card">
    <h2>Prestations Actives</h2>
    <?php if (empty($prestations)): ?>
        <p>Aucun rendez-vous actif.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Cabine</th>
                    <th>Séances</th>
                    <th>Style</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prestations as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nom_client']) ?></td>
                        <td><?= $p['numero_cabine'] ?></td>
                        <td><?= $p['nombre_seances'] ?></td>
                        <td><?= $p['type_pose'] ?></td>
                        <td>
                            <a class="btn-cancel" href="index.php?action=annuler&id=<?= $p['id'] ?>">Annuler</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>