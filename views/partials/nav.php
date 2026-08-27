<?php

use Core\User;
use Laravolt\Avatar\Avatar;

?>
 <div class="header">
        <div class="container">
            <div class="logo">
                <a href="/">Ahmed</a>
            </div>
            <ul class="nav">
                <li><a href="/" class="<?=urlIs('/')?'active':null ?>">Home</a></li>
                <li><a href="/about" class="<?=urlIs('/about')?'active':null ?>">About</a></li>
                <li><a href="/feedbacks" class=" <?=urlIs('/feedbacks')?'active':null ?>">Feedbacks</a></li>
            </ul>
                    <div class="register">
                        <?php if($_SESSION['user']['user_id']??null):?>
                        <div class="avatar">
                            <img src="<?=(new Avatar)->create(User::user()['name'])->toBase64();?>" alt="">
                        </div>
                        <a href="/logout" class="btn btn-dark">Log out</a>
                        <?php else: ?>
                        <a href="/register" class="register_btn btn btn-dark ">Register</a>
                        <?php endif; ?>
        </div>

        </div>
    </div>
    <div class="hero">
        <div class="container">
