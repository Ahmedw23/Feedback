<?php  view_partial('header.php');
 view_partial('nav.php'); 
?>

<div class="img">
    <img src="../IMG_20251031_194930.jpg" alt="">
</div>
<div class="text">
    <h2>Lgoin</h2>
    <p>Welcome back to our platform. Please enter your details to login.</p>
</div>
</div>
</div>
<div class="form">
    <div class="container">
        <form action="/sessions" method="post">
            <div class="input">
                <label for="">Email</label>
                <input name="email" type="email" class="<?php if(isset($errors['email'])) echo $errors['email'] ? 'is-invalid' : null; ?>" value="<?= old('email') ?>">
                <?php if(isset($errors['email'])) echo $errors['email'] ? "<p class='err_msg invalid-feedback'>" . $errors['email'] . "</p>" : null; ?>

            </div>
            <div class="input">
                <label for="">Password</label>
                <input name="password" type="password" class="<?php if(isset($errors['password'])) echo $errors['password'] ? 'is-invalid' : null; ?>" value="<?= $_POST['password']??''?>">
                <?php if(isset($errors['password'])) echo $errors['password'] ? "<p class='err_msg invalid-feedback'>" . $errors['password'] . "</p>" : null; ?>
            </div>
            <div class="input">
                <input type="submit" value="Log in" name="send">
            </div>
        </form>

    </div>
    <?php  view_partial('footer.php');
    ?>