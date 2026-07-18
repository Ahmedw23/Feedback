<?php  view_partial('header.php');
 view_partial('nav.php'); 
?>

<div class="img">
    <img src="../IMG_20251031_194930.jpg" alt="">
</div>
<div class="text">
    <h2>Edit Feedback</h2>
</div>
</div>
</div>
<div class="form">
    <div class="container">
        <form action="/feedback" method="post">
            <div class="input">
                <input type="hidden"  value="<?= $feedback['id'] ?>" name="id" >
                <input type="hidden"  value="PATCH" name="_method">
                <label for="">Your feedback</label>
                <textarea name="body" id="" class="<?php echo $errors['body'] ? 'is-invalid' : null; ?>"><?= $_POST['body']??''?><?= $feedback['body']?></textarea>
                <?php echo $errors['body'] ? "<p class='err_msg invalid-feedback'>" . $errors['body'] . "</p>" : null; ?>

            </div>
            <div class="input">
                <button type="submit" class="btn btn-primary" name="update">Update</button>
                <a href="/feedbacks" class="btn btn-light my-1">Cancel</a>
            </div>
        </form>

    </div>
    <?php  view_partial('footer.php');
    ?>