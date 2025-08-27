<?php
$input = 'superadmin';
$hash = '$2y$10$N4oeXxzQnmhMuoZpW77X3.NXRBZXLxtXVf7AXcVtE4hEmSx5K8Upy';

if (password_verify($input, $hash)) {
    echo "✅ MATCH: Password cocok!";
} else {
    echo "❌ FAIL: Password tidak cocok!";
}
