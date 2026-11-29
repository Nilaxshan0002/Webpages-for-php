<?php
// functions.php

/**
 * Returns the current year for copyright notice
 * @return string Current year in 4-digit format
 */
function getCurrentYear(): string {
    return date('Y');
}

/**
 * Outputs the copyright notice with current year
 */
function displayCopyright(): void {
    echo '&copy; ' . getCurrentYear() . ' Hugo Static Site Generator';
}
?>