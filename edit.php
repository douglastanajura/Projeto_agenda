<?php
include_once('templates/header.php');
/** @var string $BASE_URL */
/** @var array $contato */
?>

<div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Editar contato</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="post">
        <input type="hidden" name="type" value="edit"> <!-- pulo do miau -->
        <input type="hidden" name="id" value="<?= $contato['id'] ?>"> <!-- pulo do miau -->
        <div class="form-group">
            <label for="name">Nome do contato:</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Digite o nome"
                value="<?= $contato['name'] ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Telefone do contato:</label>
            <input type="text" class="form-control" id="phone" name="phone" placeholder="Digite o telefone"
                value="<?= $contato['phone'] ?>" required>
        </div>
        <div class=" form-group">
            <label for="observations">Observações:</label>
            <textarea type="text" class="form-control" name="observations" id="observations" rows="3"
                placeholder="Insira as observações"><?= $contato['observations'] ?></textarea>
        </div>
        <button type=" submit" class="btn btn-primary">Atualizar</button>
    </form>
</div>

<?php
include_once('./templates/footer.php');
?>