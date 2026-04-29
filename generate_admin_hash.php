<?php
// Generate password hash for admin account
$password = "Waoydriverramanko!00";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n\n";

// Verify it works
if (password_verify($password, $hash)) {
    echo "✓ Password verification successful!\n";
} else {
    echo "✗ Password verification failed!\n";
}

// Also generate a bcrypt hash with cost 10 (compatible with older PHP)
$hash_bcrypt = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
echo "\nBcrypt Hash (use this in database): " . $hash_bcrypt . "\n";
?>