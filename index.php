<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <title>YannOS Quantum Loading</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            background: #080808;
            color: #00ff00;
            font-family: Consolas, monospace;
            text-align: center;
            padding: 100px 15px 30px;
        }

        #loading-container {
            width: 80%;
            max-width: 600px;
            margin: auto;
        }

        #progress {
            width: 100%;
            height: 30px;
            background: #222;
            border: 1px solid #00ff00;
        }

        #progress-bar {
            width: 0%;
            height: 100%;
            background: #00ff00;
            transition: width 0.3s;
        }

        #percentage {
            font-size: 24px;
            margin: 20px;
        }

        #message {
            margin: 20px;
        }

        #result {
            font-size: 26px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<h1>YannOS Quantum Deluxe™</h1>
<h2>TiteFlaflaQuantique Edition 🤣</h2>

<div id="loading-container">

    <p id="message">Initialisation du noyau quantique...</p>

    <div id="progress">
        <div id="progress-bar"></div>
    </div>

    <div id="percentage">0%</div>

</div>

<div id="result" aria-live="polite"></div>

<script>
$(document).ready(function() {

    // 54 heures en millisecondes
    var delay = 194400000;

    var startTime = Date.now();
    var ajaxDone = false;
    var ajaxResult = "";
    var ajaxSuccess = false;
    var finished = false;

    var messages = [
        "Initialisation du noyau quantique...",
        "Chargement des 9^9 processeurs...",
        "Synchronisation du multivers...",
        "Calcul des 387420489 décimales de PI...",
        "Activation du TiteFlaflaQuantique...",
        "Connexion au serveur YannOS...",
        "Doudou.exe détecté...",
        "Finalisation du chargement..."
    ];

    // Requête AJAX réelle, sans attente PHP artificielle
    $.ajax({
        url: "ajax.php",
        type: "GET",
        cache: false,
        timeout: 15000,

        success: function(data) {
            ajaxResult = data;
            ajaxSuccess = true;
            ajaxDone = true;
        },

        error: function(xhr) {

            if (xhr.status === 418) {
                ajaxResult = xhr.responseText;
            } else {
                ajaxResult = "ERREUR QUANTIQUE : serveur introuvable !";
            }

            ajaxDone = true;
        }
    });

    // Progression basée sur le temps réel écoulé
    var loading = setInterval(function() {

        if (finished) {
            return;
        }

        var elapsed = Date.now() - startTime;

        var progress = Math.min(
            99,
            Math.floor((elapsed / delay) * 100)
        );

        $("#progress-bar").css("width", progress + "%");
        $("#percentage").text(progress + "%");

        var index = Math.min(
            Math.floor(progress / 13),
            messages.length - 1
        );

        $("#message").text(messages[index]);

        // Après 54 heures et réception AJAX
        if (elapsed >= delay && ajaxDone) {

            finished = true;
            clearInterval(loading);

            $("#progress-bar").css("width", "100%");
            $("#percentage").text("100%");

            $("#message").text(
                ajaxSuccess
                ? "Chargement terminé !"
                : "Erreur de chargement !"
            );

            $("#result")
                .text(ajaxResult)
                .hide()
                .fadeIn(1500, function() {

                    // Encore 54 heures avant redirection
                    var redirectStart = Date.now();

                    var redirectTimer = setInterval(function() {

                        if (Date.now() - redirectStart >= delay) {

                            clearInterval(redirectTimer);

                            window.location.href = "index.old.xhtml";
                        }

                    }, 1000);

                });
        }

    }, 1000);

});
</script>

</body>
</html>