<?php
// YannOS Quantum Teapot Edition v9.9
// Compatible PHP 7.4

header('Content-Type: text/plain; charset=UTF-8');

// On prépare le message
$message = "Hello, World! Bienvenue sur YannOS Quantum Deluxe ! :p";

// La théière réfléchit pendant 10 secondes...
sleep(10);

// Surprise !
http_response_code(418);

echo "ERROR 418: I'M A TEAPOT!\n";
echo "YannOS Quantum Deluxe refuse de servir du café.\n";
echo "Motif : $message\n";
echo "TiteFlaflaQuantique.exe has stopped working! XD";
?>