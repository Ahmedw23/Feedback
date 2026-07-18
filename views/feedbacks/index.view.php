<?php  view_partial('header.php');
 view_partial('nav.php');
?>
<div class="text">
    <h2>Past Feedbacks</h2>
</div>
<div class="box_holder">
    <div class="container">
        <?php if (empty($feedbacks)): ?>
            <p style="text-align: center;color:red;">There is no feedbacks</p>
        <?php endif; ?>
        <?php foreach($feedbacks as $feedback): ?>
            <a href="/feedback?id=<?=$feedback['id'];?>" class="box">
                <p class="info"><?php echo $feedback['body']; ?></p>
                <?php $formatted_time = date('d M, Y - h:i A', strtotime($feedback['time'])) ?>
                <p class="writer"><?php echo "By " .$feedback['name']. " on " . $formatted_time; ?></p>

            </a>
        <?php endforeach; ?>
    </div>
</div>
</div>
<?php  view_partial('footer.php');
?>