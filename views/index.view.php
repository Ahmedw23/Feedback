<?php require view_partial('header.php');
require view_partial('nav.php'); 
?>

<div class="img">
    <img src="../IMG_20251031_194930.jpg" alt="">
</div>
<div class="text">
    <h2>Feedback</h2>
    <p>Leave feedback for Ahmed</p>
</div>
</div>
</div>
<div class="form">
    <div class="container">
        <form action="/" method="post">
            <div class="input">
                <label for="">Name</label>
                <input name="name" type="text" class="<?php echo $errors['name'] ? 'is-invalid' : null; ?>" value="<?= $_POST['name']??''?>">
                <?php echo $errors['name'] ? "<p class='err_msg invalid-feedback'>" . $errors['name'] . "</p>" : null; ?>
            </div>
            <div class="input">
                <label for="">Email</label>
                <input name="email" type="email" class="<?php echo $errors['email'] ? 'is-invalid' : null; ?>" value="<?= $_POST['email']??''?>">
                <?php echo $errors['email'] ? "<p class='err_msg invalid-feedback'>" . $errors['email'] . "</p>" : null; ?>

            </div>
            <div class="input">
                <label for="">Your feedback</label>
                <textarea name="body" id="" class="<?php echo $errors['body'] ? 'is-invalid' : null; ?>"><?= $_POST['body']??''?></textarea>
                <?php echo $errors['body'] ? "<p class='err_msg invalid-feedback'>" . $errors['body'] . "</p>" : null; ?>

            </div>
            <div class="input">
                <input type="submit" value="Send" name="send">
            </div>
        </form>

    </div>
    <?php require view_partial('footer.php');
    ?>