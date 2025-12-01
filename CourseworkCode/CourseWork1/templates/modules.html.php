<style>
.modules-container {
    max-width: 1000px;
    margin: 0 auto;
}
.add-category-form {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 5px;
    margin-bottom: 30px;
}
.add-category-form h3 {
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
.categories-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.categories-table th, .categories-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}
.categories-table th {
    background-color: #007cba;
    color: white;
}
.categories-table tr:hover {
    background-color: #f5f5f5;
}
.edit-form {
    display: none;
}
.edit-input {
    width: 200px;
    padding: 5px;
    border: 1px solid #ddd;
    border-radius: 3px;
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
.btn-success {
    background-color: #28a745;
    color: white;
}
.btn-secondary {
    background-color: #6c757d;
    color: white;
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

<script>
function editCategory(id, currentName) {
    // Hide display and show edit form
    document.getElementById('display-' + id).style.display = 'none';
    document.getElementById('edit-' + id).style.display = 'block';
    document.getElementById('edit-input-' + id).value = currentName;
}

function cancelEdit(id) {
    // Show display and hide edit form
    document.getElementById('display-' + id).style.display = 'block';
    document.getElementById('edit-' + id).style.display = 'none';
}
</script>

<div class="modules-container">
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

    <h2>Modules Management (Categories)</h2>
    
    <div class="add-category-form">
        <h3>Add New Category</h3>
        <form action="" method="post">
            <input type="hidden" name="action" value="add_category">
            
            <div class="form-group">
                <label for="categoryName">Category Name:</label>
                <input type="text" name="categoryName" id="categoryName" 
                       value="<?= isset($_POST['categoryName']) ? htmlspecialchars($_POST['categoryName'], ENT_QUOTES, 'UTF-8') : '' ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Add Category</button>
        </form>
    </div>
    
    <h3>Existing Categories (<?= count($categories) ?>)</h3>
    
    <?php if (empty($categories)): ?>
        <p>No categories found.</p>
    <?php else: ?>
        <table class="categories-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= $category['id'] ?></td>
                        <td>
                            <!-- Display mode -->
                            <div id="display-<?= $category['id'] ?>">
                                <?= htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            
                            <!-- Edit mode -->
                            <div id="edit-<?= $category['id'] ?>" class="edit-form">
                                <form action="" method="post" style="display: inline;">
                                    <input type="hidden" name="action" value="edit_category">
                                    <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                                    <input type="text" name="categoryName" id="edit-input-<?= $category['id'] ?>" 
                                           class="edit-input" value="<?= htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    <button type="submit" class="btn btn-success">Save</button>
                                    <button type="button" class="btn btn-secondary" onclick="cancelEdit(<?= $category['id'] ?>)">Cancel</button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <button type="button" class="btn btn-primary" 
                                    onclick="editCategory(<?= $category['id'] ?>, '<?= htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8') ?>')">
                                Edit
                            </button>
                            
                            <form action="" method="post" style="display: inline;" 
                                  onsubmit="return confirm('Are you sure you want to delete this category?\\nNote: Categories in use by questions cannot be deleted.')">
                                <input type="hidden" name="action" value="delete_category">
                                <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
