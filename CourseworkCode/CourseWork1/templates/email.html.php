<style>
.message-container {
    border: 1px solid #ddd;
    margin: 10px 0;
    padding: 15px;
    border-radius: 5px;
    background-color: #f9f9f9;
}
.message-unread {
    background-color: #fff3cd;
    border-color: #ffeaa7;
}
.message-read {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}
.message-header {
    font-weight: bold;
    margin-bottom: 10px;
    padding-bottom: 5px;
    border-bottom: 1px solid #ddd;
}
.message-meta {
    color: #666;
    font-size: 0.9em;
    margin-bottom: 10px;
}
.message-content {
    margin: 10px 0;
    line-height: 1.5;
}
.message-actions {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #ddd;
}
.btn {
    padding: 5px 10px;
    margin-right: 10px;
    border: none;
    cursor: pointer;
    border-radius: 3px;
}
.btn-primary {
    background-color: #007cba;
    color: white;
}
.btn-danger {
    background-color: #dc3545;
    color: white;
}
.stats {
    background-color: #e9ecef;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 20px;
}
</style>

<h2>Email Messages</h2>

<div class="stats">
    <strong>Total Messages:</strong> <?= count($messages) ?> | 
    <strong>Unread:</strong> <?= $unreadCount ?> | 
    <strong>Read:</strong> <?= count($messages) - $unreadCount ?>
</div>

<?php if (empty($messages)): ?>
    <p>No messages found.</p>
<?php else: ?>
    <?php foreach ($messages as $message): ?>
        <div class="message-container <?= $message['is_read'] ? 'message-read' : 'message-unread' ?>">
            <div class="message-header">
                <?= htmlspecialchars($message['subject'], ENT_QUOTES, 'UTF-8') ?>
                <?php if (!$message['is_read']): ?>
                    <span style="color: red; font-weight: bold;">[UNREAD]</span>
                <?php endif; ?>
            </div>
            
            <div class="message-meta">
                <strong>From:</strong> <?= htmlspecialchars($message['user_name'], ENT_QUOTES, 'UTF-8') ?> 
                (<?= htmlspecialchars($message['user_email'], ENT_QUOTES, 'UTF-8') ?>)<br>
                <strong>Date:</strong> <?= date('F j, Y g:i A', strtotime($message['created_date'])) ?>
            </div>
            
            <div class="message-content">
                <?= nl2br(htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8')) ?>
            </div>
            
            <div class="message-actions">
                <?php if (!$message['is_read']): ?>
                    <form action="" method="post" style="display: inline;">
                        <input type="hidden" name="action" value="mark_read">
                        <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                        <button type="submit" class="btn btn-primary">Mark as Read</button>
                    </form>
                <?php endif; ?>
                
                <form action="" method="post" style="display: inline;" 
                      onsubmit="return confirm('Are you sure you want to delete this message?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>