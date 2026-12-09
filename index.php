<?php
include_once('./templates/header.php');
/** @var array $contacts */
/** @var string $BASE_URL */
?>

<div class="container">
    <?php if (isset($printMsg) && $printMsg != ""): ?>
    <p id="msg"> <?= $printMsg ?></p>
    <?php endif; ?>

    <h1 id="main-title">Minha Agenda</h1>

    <?php if (count($contacts) > 0): ?>
    <table class="table" id="contacts-table">
        <thead class="thead-custom">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nome</th>
                <th scope="col">Telefone</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contatos): ?>
            <tr>
                <td class="id-style" scope="row"><?= $contatos['id'] ?></td>
                <td scope="row"><?= $contatos['name'] ?></td>
                <td scope="row"><?= $contatos['phone'] ?></td>
                <td class="actions">
                    <a href="<?= $BASE_URL ?>show.php?id=<?= $contatos["id"] ?>"><i
                            class="fas fa-eye check-icon"></i></a>
                    <a href="<?= $BASE_URL ?>edit.php?id=<?= $contatos["id"] ?>"><i
                            class="fas fa-edit edit-icon"></i></a>
                    <form class="delete-form" action="<?= $BASE_URL ?>/config/process.php" method="post">
                        <input type="hidden" name="type" value="delete">
                        <input type="hidden" name="id" value=<?= $contatos['id'] ?>>
                        <button class="delete-btn" name="btn_deletar" type="submit"><i
                                class="fas fa-times delete-icon"></i></button>
                    </form>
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