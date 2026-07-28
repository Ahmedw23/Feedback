<?php  view_partial('header.php');
 view_partial('nav.php'); 
?>

<div class="img">
    <img src="../IMG_20251031_194930.jpg" alt="">
</div>
<div class="text">
    <h2>Register</h2>
    <p>Please fill out the form to register</p>
</div>
</div>
</div>
<div class="form">
    <div class="container">
        <form action="/register" method="post">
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
                <label for="">Password</label>
                <input name="password" type="password" class="<?php echo $errors['password'] ? 'is-invalid' : null; ?>" value="<?= $_POST['password']??''?>">
                <?php echo $errors['password'] ? "<p class='err_msg invalid-feedback'>" . $errors['password'] . "</p>" : null; ?>
            </div>
            <div class="input">
                <input type="submit" value="Register" name="send">
            </div>
        </form>

    </div>
    <?php  view_partial('footer.php');
    ?>