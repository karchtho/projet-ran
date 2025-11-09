<?php
// Admin princiapl
echo password_hash('admin1234', PASSWORD_DEFAULT) . " ";

// Admin pseudo
echo password_hash('1357', PASSWORD_DEFAULT) . " ";

// Membre
echo password_hash('1234', PASSWORD_DEFAULT);
