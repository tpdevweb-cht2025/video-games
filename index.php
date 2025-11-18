<?php require("./games.php"); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Top 8 jeux vidéos</h1>
    <div class="games">
        <?php foreach ($games as $game): ?>
            <div class="game">
                <img src="<?php echo $game["thumbnail"]; ?>" alt="<?php echo $game["name"] ?>">
                <div class="content">
                    <h2><?php echo $game["name"] ?> <span><?php echo $game["release_year"]; ?></span></h2>
                    <p>Style : <?php echo $game["style"]; ?></p>
                    <p>PEGI : <?php echo $game["pegi"]; ?></p>
                    <div class="main_characters">
                        <?php foreach ($game["main_characters"] as $character): ?>
                            <a href=""><?php echo $character; ?></a>
                        <?php endforeach; ?>
                    </div>
                    <div class="platforms">
                        <p>Disponible sur <?php echo implode(", ", $game["plateformes"]); ?>.</p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>

</html>