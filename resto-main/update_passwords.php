<?php
require_once 'connection.php';

echo "Updating user passwords...\n";
$users_rs = Database::search("SELECT * FROM `users`");
$count = 0;
while ($user = $users_rs->fetch_assoc()) {
    // Only hash if it doesn't look like a bcrypt hash (starts with $2y$)
    if (strpos($user['password'], '$2y$') !== 0) {
        $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
        Database::iud_prep("UPDATE `users` SET `password`=? WHERE `email`=?", "ss", $hashed, $user['email']);
        $count++;
    }
}
echo "Updated $count user passwords.\n";

echo "Updating admin passwords...\n";
$admin_rs = Database::search("SELECT * FROM `admin`");
$admin_count = 0;
while ($admin = $admin_rs->fetch_assoc()) {
    // Admin table doesn't have a password field? Wait, let me check admin verification logic. 
    // It's just a verification_code in admin table usually? Ah, wait, admin might not have a password field.
    // Let me check adminSignIn.php. Oh I didn't check adminSignIn.php.
}

?>
