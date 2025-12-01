<form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="questionid" value="<?=$question['id']?>">
    
    <label for='questiontext'>Edit your question here:</label>
    <textarea name="questiontext" cols="40" rows="3"><?=$question['questiontext']?></textarea>
    
    <br><br>
    
    <label for="image">Change image:</label>
    <input type="file" name="image" id="image" accept="image/*">
    <?php if (!empty($question['image'])): ?>
        <?php 
        // Xác định đường dẫn hình ảnh dựa trên vị trí hiện tại
        $imagePath = 'images/' . htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8');
        if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false || strpos($_SERVER['REQUEST_URI'], '/users/') !== false) {
            $imagePath = '../' . $imagePath;
        }
        ?>
        <p>Current image: <img src="<?=$imagePath?>" alt="Current image" style="max-width: 100px; max-height: 100px;"></p>
        <input type="hidden" name="current_image" value="<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>">
    <?php endif; ?>
    
    <br><br>

    <label for="authors">Select author:</label>
    <select name="authors" id="authors">
        <option value="">select an author</option>
        <?php foreach ($authors as $author): ?>
            <option value="<?=htmlspecialchars($author['id'], ENT_QUOTES, 'UTF-8')?>"
                <?= ($author['id'] == $question['authorid']) ? 'selected' : '' ?>>
                <?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <br><br>
    
    <label for="categories">Select category:</label>
    <select name="categories" id="categories">
        <option value="">select a category</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?=htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8')?>"
                <?= ($category['id'] == $question['categoryid']) ? 'selected' : '' ?>>
                <?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>
    
    <input type="submit" name="submit" value="Save">
</form>