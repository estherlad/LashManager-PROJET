<div class="card">
    <h2>Statistiques Globales</h2>
    <p><strong>Chiffre d'Affaires prévisionnel :</strong> <?= number_format($ca, 0, ',', ' ') ?> FCFA</p>
    
    <hr style="border: 1px solid #000; margin: 15px 0;">
    
    <h3>Séjour / Suivi le plus long</h3>
    <?php if (empty($records)): ?>
        <p>Aucune prestation active.</p>
    <?php else: ?>
        <?php foreach ($records as $r): ?>
            <p>👑 <strong><?= htmlspecialchars($r['nom_client']) ?></strong> - Cabine <?= $r['numero_cabine'] ?> (<?= $r['nombre_seances'] ?> séances en gamme <?= $r['type_pose'] ?>)</p>
        <?php endforeach; ?>
    <?php endif; ?>
</div>