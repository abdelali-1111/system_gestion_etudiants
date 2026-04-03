<?php require_once APP_ROOT . '/views/includes/header.php'; ?>

<div class="print-header">
    <h2>Faculté des sciences Semlalia</h2>
    <p>Année académique <?php echo date('Y') - 1; ?>-<?php echo date('Y'); ?></p>
</div>

<div class="container">
    <h1>Fiche de l'étudiant</h1>
    
    <div class="student-info">
        <div class="student-name"><?php echo htmlspecialchars($data['etudiant']['Nom']); ?></div>
    </div>
    
    <div class="grades">
        <div class="grade-box">
            <div class="grade-title">Mathématiques</div>
            <div class="grade-value"><?php echo htmlspecialchars($data['etudiant']['Maths']); ?>/20</div>
        </div>
        
        <div class="grade-box">
            <div class="grade-title">Informatique</div>
            <div class="grade-value"><?php echo htmlspecialchars($data['etudiant']['Informatique']); ?>/20</div>
        </div>
    </div>
    
    <div class="average">
        <div class="grade-title">Moyenne générale</div>
        <div class="average-value"><?php echo number_format($data['moyenne'], 2); ?>/20</div>
    </div>
    
    <div class="observation <?php echo $data['moyenne'] >= 10 ? 'success' : 'fail'; ?>">
        <?php echo htmlspecialchars($data['observation']); ?>
    </div>
</div>

<div class="print-footer">
    <p>Document généré le <?php echo date('d/m/Y à H:i:s'); ?></p>
</div>

<div class="no-print">
    <button onclick="window.print()" class="btn">Imprimer cette fiche</button>
    <a href="<?php echo URL; ?>index.php?c=etudiant&m=liste" class="back-link">Retour à la liste</a>
</div>

<script>
    // Déclencher automatiquement l'impression
    window.onload = function() {
        // Attendre un peu pour que la page soit complètement chargée
        setTimeout(function() {
            window.print();
        }, 500);
    };
</script>

<?php require_once APP_ROOT . '/views/includes/footer.php'; ?>

