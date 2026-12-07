<?php
include_once('./templates/header.php');
/** @var array $contato */
?>

<div class="container" id="view-contact-container">
    <?php include_once("./templates/backbtn.html"); ?>
    <h1 id="main-title"><?= $contato["name"] ?></h1>
    <p class="bold">Telefone:</p>
    <p><?= $contato["phone"] ?></p>
    <p class="bold">Observações:</p>
    <p><?= $contato["observations"] ?></p>
</div>

<?php
include_once('./templates/footer.php');
?>
