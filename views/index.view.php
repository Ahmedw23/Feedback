<?php  view_partial('header.php');
 view_partial('nav.php'); 
 use Core\Auth;
 $errors =['name'=>'',
 'email'=>'',
 'body'=>''];
?>

<div class="img">
    <img src="../IMG_20251031_194930.jpg" alt="">
</div>
<div class="text">
    <h2>Feedback</h2>
    <p>Hello <?php echo Auth::user()['name'] ?? 'Guest'; ?></p>
    <p>Leave feedback for Ahmed</p>
</div>
</div>
</div>
<div class="form">
    <div class="container">
        <?php if(isset($_SESSION['user']['user_id'])):?>
        <form action="/feedbacks" method="post">
            <div class="input">
                <label for="">Name</label>
                <input readonly name="name" type="text" class="<?php echo $errors['name'] ? 'is-invalid' : null; ?>" value="<?php echo Auth::user()['name'] ?? 'Guest'; ?>">
                <?php echo $errors['name'] ? "<p class='err_msg invalid-feedback'>" . $errors['name'] . "</p>" : null; ?>
            </div>
            <div class="input">
                <label for="">Email</label>
                <input readonly name="email" type="email" class="<?php echo $errors['email'] ? 'is-invalid' : null; ?>" value="<?php echo Auth::user()['email'] ?? 'Guest'.random_int(1, 1000).'@example.com'; ?>">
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
        <?php else:?>
            <div class="text my-2">
                <p>You must be signed in to leave a feedback</p>
            </div>
            <div class="log-in my-2">
                <a href="/login" class="log-in btn btn-dark mx-1">Log in</a>
                <a href="/register" class="register btn btn-light mx-1">Register</a>
            </div>
        <?php endif?>
        

    </div>
    <?php  view_partial('footer.php');
    ?>