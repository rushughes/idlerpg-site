<?php

include("config.php");

$irpg_page_title = "Contact";

include("header.php");

    if (!empty($_POST['from']) && !empty($_POST['text'])) {
        mail($admin_email,"IRPG: ".$_POST['from'],
             "Name: ".$_POST['name']."\nE-mail: ".$_POST['from']."\n\n".
             $_POST['text'],"From: ".$_POST['from']."\r\n");
        echo('      <blockquote>Thanks for your submission.</blockquote>');
    }
    else {
        echo('
        <form method="post" action="contact.php" class="contact-form">
            <label for="from">Your e-mail address</label>
            <input type="text" size="20" maxlength="50" name="from" id="from" />
            <label for="name">Your name</label>
            <input type="text" size="20" maxlength="50" name="name" id="name" />
            <label for="text">Your Message</label>
            <textarea name="text" id="text" rows="6" cols="44"></textarea>
            <input type="submit" value="Send" />
        </form>
');
    }
    include("footer.php");
?>
