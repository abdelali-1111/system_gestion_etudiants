<?php require_once APP_ROOT . '/views/includes/header.php'; ?>

<div>
    <h2>Ajouter un étudiant</h2>
    
    <form action="<?php echo URL; ?>index.php?c=etudiant&m=add" method="post">
        <input type="text" placeholder="Nom de l'étudiant" name="nom" required>
        <input type="number" placeholder="Maths" name="math" min="0" max="20" required>
        <input type="number" placeholder="Informatique" name="informatique" min="0" max="20" required>
        <div class="container">
            <button type="submit" name="ajouter">Ajouter</button>
            <button><a href="<?php echo URL; ?>index.php?c=etudiant&m=liste">Afficher</a></button>
            <button><a href="<?php echo URL; ?>index.php?c=home&m=logout">Déconnexion</a></button>
        </div>
    </form>

    <?php if(isset($data['success'])) : ?>
        <p class="success-message"><?php echo $data['success']; ?></p>
    <?php endif; ?>

    <?php if(isset($data['error'])) : ?>
        <p class="error-message"><?php echo $data['error']; ?></p>
    <?php endif; ?>
</div>

<?php require_once APP_ROOT . '/views/includes/footer.php'; ?>

