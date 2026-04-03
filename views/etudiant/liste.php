<?php require_once APP_ROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h1>Liste des étudiants</h1>
    
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Maths</th>
                <th>Informatique</th>
                <th>Moyenne</th>
                <th>Observation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['etudiants'] as $etudiant): ?>
                <?php 
                $etudiantObj = new Etudiant();
                $etudiantObj->init($etudiant['Nom'], $etudiant['Maths'], $etudiant['Informatique']);
                $moy = $etudiantObj->moyenne();
                $observation = $etudiantObj->observation(); 
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($etudiant['Nom']); ?></td>
                    <td><?php echo htmlspecialchars($etudiant['Maths']); ?></td>
                    <td><?php echo htmlspecialchars($etudiant['Informatique']); ?></td>
                    <td><?php echo number_format($moy, 2); ?></td>
                    <td class="<?php echo $moy >= 10 ? 'observation-success' : 'observation-fail'; ?>">
                        <?php echo $observation; ?>
                    </td>
                    <td class="actions">
                        <a href="<?php echo URL; ?>index.php?c=etudiant&m=edit&id=<?php echo $etudiant['ID']; ?>" class="edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?php echo URL; ?>index.php?c=etudiant&m=delete&id=<?php echo $etudiant['ID']; ?>" 
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')" 
                            class="delete">
                            <i class="fas fa-trash"></i>
                        </a>
                        <a href="<?php echo URL; ?>index.php?c=etudiant&m=viewStudent&id=<?php echo $etudiant['ID']; ?>" 
                            target="_blank" 
                            class="print">
                            <i class="fas fa-print"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="deconnexion-form">
        <a href="<?php echo URL; ?>index.php?c=home&m=logout" class="btn">Déconnexion</a>
    </div>
    <a href="<?php echo URL; ?>index.php?c=etudiant" class="back-link">← Retour à la liste</a>
</div>

<?php require_once APP_ROOT . '/views/includes/footer.php'; ?>

