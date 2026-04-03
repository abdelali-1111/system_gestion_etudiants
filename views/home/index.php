<?php require_once APP_ROOT . '/views/includes/header.php'; ?>

<div class="image">
    <img src="https://stagiairesdocs.s3.eu-west-3.amazonaws.com/wp-content/uploads/2024/02/24151139/SEMLALIA-FS.png">
</div>
<div class="separator"></div>

<form class="log" action="<?php echo URL; ?>" method="post">
    <div class="login-header">
        <header>LOGIN</header>
    </div>

    <div class="input-box">
        <input type="text" placeholder="Identifiant" class="input-field" name="nom">
    </div>

    <div class="input-box">
        <input type="password" placeholder="password" class="input-field" name="pass">
    </div>

    <div class="btn">
        <input type="submit" name="envoyer" value="valider" class="btn-va">    
    </div>

    <?php if(isset($data['error'])) : ?>
        <div class="error-message"><?php echo $data['error']; ?></div>
    <?php endif; ?>
</form>

<?php require_once APP_ROOT . '/views/includes/footer.php'; ?>

