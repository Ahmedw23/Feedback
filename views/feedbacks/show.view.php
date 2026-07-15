<?php require view_partial('header.php');
require view_partial('nav.php'); ?>

<div class="text">
    <h2 class="mb-2">Feedback</h2>
    <p>
        <?= $feedback['body']?>
    </p>
    <p>
        on <?= $feedback['time']?>
    </p>
    <a href="/feedbacks">Go back</a>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?= $feedback['id'] ?>">
        <button class="btn btn-danger" type="submit">Delete</button>
    </form>
</div>
</div>
</div>
<?php require view_partial('footer.php');
?>