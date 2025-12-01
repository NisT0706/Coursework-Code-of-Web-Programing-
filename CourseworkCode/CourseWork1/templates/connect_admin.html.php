<?php if (isset($success)): ?>
    <div class="success-message" style="color: green; padding: 10px; margin: 10px 0; border: 1px solid green; background-color: #f0fff0;">
        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="error-message" style="color: red; padding: 10px; margin: 10px 0; border: 1px solid red; background-color: #fff0f0;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<h2>Connect with Admin</h2>
<p>Send a message to the administrator using the form below:</p>

<form action="" method="post" style="max-width: 600px;">
    <div style="margin-bottom: 15px;">
        <label for="user_name">Your Name *:</label><br>
        <input type="text" name="user_name" id="user_name" 
               value="<?= isset($_POST['user_name']) ? htmlspecialchars($_POST['user_name'], ENT_QUOTES, 'UTF-8') : '' ?>"
               style="width: 100%; padding: 8px; margin-top: 5px;" required>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="user_email">Your Email *:</label><br>
        <input type="email" name="user_email" id="user_email" 
               value="<?= isset($_POST['user_email']) ? htmlspecialchars($_POST['user_email'], ENT_QUOTES, 'UTF-8') : '' ?>"
               style="width: 100%; padding: 8px; margin-top: 5px;" required>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="subject">Subject *:</label><br>
        <input type="text" name="subject" id="subject" 
               value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject'], ENT_QUOTES, 'UTF-8') : '' ?>"
               style="width: 100%; padding: 8px; margin-top: 5px;" required>
    </div>
    
    <div style="margin-bottom: 15px;">
        <label for="message">Message *:</label><br>
        <textarea name="message" id="message" rows="6" 
                  style="width: 100%; padding: 8px; margin-top: 5px; resize: vertical;" required><?= isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') : '' ?></textarea>
    </div>
    
    <div style="margin-bottom: 15px;">
        <input type="submit" name="send_message" value="Send to Admin" 
               style="background-color: #007cba; color: white; padding: 10px 20px; border: none; cursor: pointer; font-size: 16px;">
    </div>
</form>