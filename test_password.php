<?php
$hash = '$2y$10$4PTPmDVuRBSykOeTieM3Lu61430utg.TXa70YmOLjJ9TE3t3pjMHa';

if (password_verify('123', $hash)) {
    echo "PASSWORD BENAR";
} else {
    echo "PASSWORD SALAH";
}
