<style>
.user-manager {
    max-width: 1200px;
    margin: 0 auto;
}
.add-user-form {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 5px;
    margin-bottom: 30px;
}
.add-user-form h3 {
    margin-top: 0;
    color: #333;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}
.form-group input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 3px;
    box-sizing: border-box;
}
.users-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.users-table th, .users-table td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
.users-table th {
    background-color: #007cba;
    color: white;
}
.users-table tr:hover {
    background-color: #f5f5f5;
}
.btn {
    padding: 5px 10px;
    margin: 2px;
    border: none;
    cursor: pointer;
    border-radius: 3px;
    text-decoration: none;
    display: inline-block;
}
.btn-primary {
    background-color: #007cba;
    color: white;
}
.btn-danger {
    background-color: #dc3545;
    color: white;
}
.btn-warning {
    background-color: #ffc107;
    color: #212529;
}
.btn-success {
    background-color: #28a745;
    color: white;
}
.status-active {
    color: green;
    font-weight: bold;
}
.status-inactive {
    color: red;
    font-weight: bold;
}
.success-message {
    color: green;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid green;
    background-color: #f0fff0;
    border-radius: 3px;
}
.error-message {
    color: red;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid red;
    background-color: #fff0f0;
    border-radius: 3px;
}
</style>

<div class="user-manager">
    <?php if (isset($success)): ?>
        <div class="success-message">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="error-message">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
    
    <h3>Existing Users (<?= count($users) ?>)</h3>
    
    <?php if (empty($users)): ?>
        <p>No users found.</p>
    <?php else: ?>
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Full Name</th>
                    <th>Created Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= date('M j, Y', strtotime($user['created_date'])) ?></td>
                        
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>