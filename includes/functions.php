<?php
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function getFileIcon($type) {
    $icons = [
        'pdf' => '📕',
        'doc' => '📘',
        'docx' => '📘',
        'jpg' => '🖼️',
        'png' => '🖼️'
    ];
    return $icons[$type] ?? '📄';
}
?>