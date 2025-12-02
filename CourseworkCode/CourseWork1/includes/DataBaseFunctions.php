<?php
function totalQuestions($pdo){
    $query = $pdo->prepare('SELECT COUNT(*) FROM coursework_table');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}

function query($pdo, $sql, $parameters = []){
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function getQuestion($pdo, $id){
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM coursework_table WHERE id = :id', $parameters);
    return $query->fetch();
}

function updateQuestion($pdo, $questionid, $questiontext){
    $query = 'UPDATE coursework_table SET questiontext=:questiontext WHERE id=:id';
    $parameters = [':questiontext' => $questiontext, ':id' => $questionid];
    query($pdo, $query, $parameters);
}

function deleteQuestion($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM coursework_table WHERE id=:id', $parameters);
}

function insertQuestion($pdo, $questiontext, $imageName, $authorid, $categoryid, $user_id = null){
    $query = 'INSERT INTO coursework_table (questiontext, questiondate, authorid, image, categoryid, user_id) VALUES (:questiontext, CURDATE(), :authorid, :image, :categoryid, :user_id)';
    $parameters = [
        ':questiontext' => $questiontext,
        ':image' => $imageName,
        ':authorid' => $authorid,
        ':categoryid' => $categoryid,
        ':user_id' => $user_id
    ];
    query($pdo, $query, $parameters);
}

function updateQuestionFull($pdo, $questionid, $questiontext, $imageName, $authorid, $categoryid, $user_id = null){
    $query = 'UPDATE coursework_table SET questiontext=:questiontext, image=:image, authorid=:authorid, categoryid=:categoryid, user_id=:user_id WHERE id=:id';
    $parameters = [
        ':questiontext' => $questiontext,
        ':image' => $imageName,
        ':authorid' => $authorid,
        ':categoryid' => $categoryid,
        ':user_id' => $user_id,
        ':id' => $questionid
    ];
    query($pdo, $query, $parameters);
}

function uploadImage($imageFile, $uploadDir = 'images/') {
    $imageName = null;
    if(isset($imageFile) && $imageFile['error'] == 0){
        $allowedTypes = ['image/png', 'image/jpg', 'image/jpeg'];
        $fileType = $imageFile['type'];
        
        if(in_array($fileType, $allowedTypes)){
            $imageName = $imageFile['name'];
            $uploadPath = $uploadDir . $imageName;
            
            // Di chuyển file vào thư mục images
            if(move_uploaded_file($imageFile['tmp_name'], $uploadPath)){
                // Upload thành công
                return $imageName;
            } else {
                throw new Exception('Failed to upload image');
            }
        } else {
            throw new Exception('Invalid image type');
        }
    }
    return $imageName;
}

function allAuthors($pdo){
    $authors = query($pdo, 'SELECT * FROM author');
    return $authors->fetchAll();
}

function allCategories($pdo){
    $categories = query($pdo, 'SELECT * FROM category');
    return $categories->fetchAll();
}

function allQuestion($pdo){
    $questions = query($pdo, 'SELECT 
        coursework_table.id, 
        questiontext, 
        author.name, 
        author.email, 
        image, 
        categoryName,
        users.username,
        users.full_name as user_full_name
    FROM coursework_table
    INNER JOIN author ON authorid = author.id
    INNER JOIN category ON categoryid = category.id
    LEFT JOIN users ON coursework_table.user_id = users.id
    ORDER BY coursework_table.id DESC');
    return $questions->fetchAll();
}

// Functions for user messages
function sendMessageToAdmin($pdo, $userName, $userEmail, $subject, $message) {
    $query = 'INSERT INTO user_messages (user_name, user_email, subject, message) VALUES (:user_name, :user_email, :subject, :message)';
    $parameters = [
        ':user_name' => $userName,
        ':user_email' => $userEmail,
        ':subject' => $subject,
        ':message' => $message
    ];
    query($pdo, $query, $parameters);
}

function getAllMessages($pdo) {
    $messages = query($pdo, 'SELECT 
        user_messages.*,
        users.username,
        users.full_name,
        users.email as user_email_verified
    FROM user_messages 
    LEFT JOIN users ON user_messages.user_id = users.id 
    ORDER BY created_date DESC');
    return $messages->fetchAll();
}

function getUnreadMessagesCount($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) as count FROM user_messages WHERE is_read = FALSE');
    $result = $query->fetch();
    return $result['count'];
}

function markMessageAsRead($pdo, $messageId) {
    $query = 'UPDATE user_messages SET is_read = TRUE WHERE id = :id';
    $parameters = [':id' => $messageId];
    query($pdo, $query, $parameters);
}

function deleteMessage($pdo, $messageId) {
    $query = 'DELETE FROM user_messages WHERE id = :id';
    $parameters = [':id' => $messageId];
    query($pdo, $query, $parameters);
}

// Functions for user management
function createUser($pdo, $username, $email, $password, $fullName) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query = 'INSERT INTO users (username, email, password, full_name) VALUES (:username, :email, :password, :full_name)';
    $parameters = [
        ':username' => $username,
        ':email' => $email,
        ':password' => $hashedPassword,
        ':full_name' => $fullName
    ];
    query($pdo, $query, $parameters);
}

function getAllUsers($pdo) {
    $users = query($pdo, 'SELECT id, username, email, full_name, created_date, is_active FROM users ORDER BY created_date DESC');
    return $users->fetchAll();
}

function getUserByEmailOrUsername($pdo, $emailOrUsername) {
    $query = 'SELECT * FROM users WHERE (email = :login OR username = :login) AND is_active = TRUE';
    $parameters = [':login' => $emailOrUsername];
    $result = query($pdo, $query, $parameters);
    return $result->fetch();
}

function deleteUser($pdo, $userId) {
    $query = 'DELETE FROM users WHERE id = :id';
    $parameters = [':id' => $userId];
    query($pdo, $query, $parameters);
}

function toggleUserStatus($pdo, $userId, $isActive) {
    $query = 'UPDATE users SET is_active = :is_active WHERE id = :id';
    $parameters = [':is_active' => $isActive ? 1 : 0, ':id' => $userId];
    query($pdo, $query, $parameters);
}

// Functions for category management
function addCategory($pdo, $categoryName) {
    $query = 'INSERT INTO category (categoryName) VALUES (:categoryName)';
    $parameters = [':categoryName' => $categoryName];
    query($pdo, $query, $parameters);
}

function updateCategory($pdo, $categoryId, $categoryName) {
    $query = 'UPDATE category SET categoryName = :categoryName WHERE id = :id';
    $parameters = [':categoryName' => $categoryName, ':id' => $categoryId];
    query($pdo, $query, $parameters);
}

function deleteCategory($pdo, $categoryId) {
    // Check if category is used by questions
    $checkQuery = 'SELECT COUNT(*) as count FROM coursework_table WHERE categoryid = :id';
    $checkResult = query($pdo, $checkQuery, [':id' => $categoryId]);
    $count = $checkResult->fetch()['count'];
    
    if ($count > 0) {
        throw new PDOException('Category is in use by ' . $count . ' question(s)');
    }
    
    $query = 'DELETE FROM category WHERE id = :id';
    $parameters = [':id' => $categoryId];
    query($pdo, $query, $parameters);
}

// Category management handler functions
function handleCategoryAdd($pdo, $categoryName) {
    $categoryName = trim($categoryName);
    
    if (empty($categoryName)) {
        return ['error' => 'Please enter a category name.'];
    }
    
    try {
        addCategory($pdo, $categoryName);
        return ['success' => 'Category added successfully!'];
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            return ['error' => 'Category name already exists.'];
        } else {
            return ['error' => 'Error adding category: ' . $e->getMessage()];
        }
    }
}

function handleCategoryEdit($pdo, $categoryId, $categoryName) {
    $categoryName = trim($categoryName);
    
    if (empty($categoryName)) {
        return ['error' => 'Please enter a category name.'];
    }
    
    try {
        updateCategory($pdo, $categoryId, $categoryName);
        return ['success' => 'Category updated successfully!'];
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            return ['error' => 'Category name already exists.'];
        } else {
            return ['error' => 'Error updating category: ' . $e->getMessage()];
        }
    }
}

function handleCategoryDelete($pdo, $categoryId) {
    try {
        deleteCategory($pdo, $categoryId);
        return ['success' => 'Category deleted successfully!'];
    } catch (PDOException $e) {
        return ['error' => 'Error deleting category. It may be used by existing questions.'];
    }
}

// User management handler functions
function handleUserAdd($pdo, $username, $email, $password, $fullName) {
    $username = trim($username);
    $email = trim($email);
    $password = trim($password);
    $fullName = trim($fullName);
    
    if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
        return ['error' => 'Please fill in all fields.'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['error' => 'Please enter a valid email address.'];
    }
    
    if (strlen($password) < 6) {
        return ['error' => 'Password must be at least 6 characters long.'];
    }
    
    try {
        createUser($pdo, $username, $email, $password, $fullName);
        return ['success' => 'User created successfully!'];
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            return ['error' => 'Username or email already exists.'];
        } else {
            return ['error' => 'Error creating user: ' . $e->getMessage()];
        }
    }
}

function handleUserDelete($pdo, $userId) {
    try {
        deleteUser($pdo, $userId);
        return ['success' => 'User deleted successfully!'];
    } catch (Exception $e) {
        return ['error' => 'Error deleting user: ' . $e->getMessage()];
    }
}

function handleUserStatusToggle($pdo, $userId, $isActive) {
    try {
        toggleUserStatus($pdo, $userId, $isActive);
        return ['success' => 'User status updated successfully!'];
    } catch (Exception $e) {
        return ['error' => 'Error updating user status: ' . $e->getMessage()];
    }
}

// Message handling functions
function handleSendMessage($pdo, $userName, $userEmail, $subject, $message) {
    $userName = trim($userName);
    $userEmail = trim($userEmail);
    $subject = trim($subject);
    $message = trim($message);
    
    if (empty($userName) || empty($userEmail) || empty($subject) || empty($message)) {
        return ['error' => 'Please fill in all fields.'];
    }
    
    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
        return ['error' => 'Please enter a valid email address.'];
    }
    
    try {
        sendMessageToAdmin($pdo, $userName, $userEmail, $subject, $message);
        return ['success' => 'Your message has been sent successfully! The administrator will review it soon.'];
    } catch (Exception $e) {
        return ['error' => 'Error sending message: ' . $e->getMessage()];
    }
}

function handleMessageAction($pdo, $action, $messageId) {
    try {
        if ($action === 'mark_read') {
            markMessageAsRead($pdo, $messageId);
            return ['success' => 'Message marked as read.'];
        } elseif ($action === 'delete') {
            deleteMessage($pdo, $messageId);
            return ['success' => 'Message deleted successfully.'];
        }
        return ['error' => 'Invalid action.'];
    } catch (Exception $e) {
        return ['error' => 'Error processing message: ' . $e->getMessage()];
    }
}

// User authentication
function authenticateUser($pdo, $login, $password) {
    $user = getUserByEmailOrUsername($pdo, $login);
    
    if (!$user) {
        return ['error' => 'Invalid email/username or password.'];
    }
    
    if (!password_verify($password, $user['password'])) {
        return ['error' => 'Invalid email/username or password.'];
    }
    
    return ['success' => 'Login successful!', 'user' => $user];
}