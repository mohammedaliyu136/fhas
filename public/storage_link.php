<?php

$target = '/home/username/food_advisory/storage/app/public'; // Update this path to your detailed storage path
$shortcut = __DIR__ . '/storage';

if (file_exists($shortcut)) {
    echo "Symlink already exists!";
} else {
    // Attempt to create symlink
    if (symlink($target, $shortcut)) {
        echo "Symlink created successfully!";
    } else {
        echo "Failed to create symlink. Check permissions and paths.";
    }
}
