<div class="card">
    <h2>Prendre un Rendez-vous</h2>
    <form action="index.php?action=creer" method="POST">
        <label>Nom de la Cliente :</label>
        <input type="text" name="nom_client" required placeholder="Ex: Aminata">

        <label>Numéro de Cabine :</label>
        <input type="number" name="numero_cabine" required placeholder="Ex: 2">

        <label>Nombre de Séances :</label>
        <input type="number" name="nombre_nuits" required placeholder="Ex: 3">

        <label>Type de Pose :</label>
        <select name="type_chambre">
            <option value="STANDARD">STANDARD (25 000 FCFA)</option>
            <option value="CONFORT">CONFORT (50 000 FCFA)</option>
            <option value="SUITE">SUITE (100 000 FCFA)</option>
        </select>

        <button type="submit">Enregistrer la Prestation</button>
    </form>
</div>