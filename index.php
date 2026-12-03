<?php
include_once('./templates/header.php');
?>

<div class="container">
    <?php if (isset($printMsg) && $printMsg != ""): ?>
    <p id="msg"> <?= $printMsg ?></p>
    <?php endif; ?>

    <h1 id="main-title">Minha Agenda</h1>

    <?php if (count($contacts) > 0): ?>
    <table class="table" id="contacts-table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nome</th>
                <th scope="col">Telefone</th>
                <th scope="col">#</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contatos): ?>
            <tr>
                <td scope="row"><?= $contatos['id'] ?></td>
                <td scope="row"><?= $contatos['name'] ?></td>
                <td scope="row"><?= $contatos['phone'] ?></td>
                <td class="actions">
                    <a href="#"><i class="fas fa-eye check-icon"></i></a>
                    <a href="#"><i class="fas fa-edit edit-icon"></i></a>
                    <button type="submit"><i class="fas fa-times delete-icon"></i></button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <id id="empty-list-text">Ainda não há contatos na sua agenda, <a href="<?= $BASE_URL ?>create.php">clique aqui para
            adicionar</a>.</id>
    <?php endif; ?>

</div>

<?php
include_once('./templates/footer.php');
?>
