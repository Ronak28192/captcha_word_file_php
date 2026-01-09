<?php
session_start();

if ($_POST['captcha_input'] == $_SESSION['captcha']) {
    echo "<h2 style='color:green'>Captcha Matched ✔</h2>";
} else {
    echo "<h2 style='color:red'>Captcha Incorrect ❌</h2>";
}
?>
