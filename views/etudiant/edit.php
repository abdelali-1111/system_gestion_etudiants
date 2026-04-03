<?php require_once APP_ROOT . '/views/includes/header.php'; ?>

<div class="container">
    <h1>Modifier un étudiant</h1>
    
    <form action="<?php echo URL; ?>index.php?c=etudiant&m=edit&id=<?php echo $data['etudiant']['ID']; ?>" method="post">
        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($data['etudiant']['Nom']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="math">Mathématiques :</label>
            <input type="number" id="math" name="math" value="<?php echo htmlspecialchars($data['etudiant']['Maths']); ?>" min="0" max="20" step="0.01" required>
        </div>
        
        <div class="form-group">
            <label for="info">Informatique :</label>
            <input type="number" id="info" name="info" value="<?php echo htmlspecialchars($data['etudiant']['Informatique']); ?>" min="0" max="20" step="0.01" required>
        </div>
        
        <input type="submit" value="Sauvegarder">
    </form>
    
    <?php if(isset($data['error'])) : ?>
        <p class="error-message"><?php echo $data['error']; ?></p>
    <?php endif; ?>
    
    <a href="<?php echo URL; ?>index.php?c=etudiant&m=liste" class="back-link">← Retour à la liste</a>
</div>

<?php require_once APP_ROOT . '/views/includes/footer.php'; ?>

