<?php
// Étape 5 ★★★ (bonus) : GET api/pokemon.php?id=25 donne un seul Pokémon propre, en JSON.
//   Réponses : 400 si l'id manque ou n'est pas un nombre entier, 404 si aucun Pokémon n'a cet id.

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/pokemon.php';

// TODO 5 ★★★ À toi de jouer. Pourquoi, découpage et indices : page de l'étape 5, section « TODO 5 ».
$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if ($id) {
    $poke = findPokemon(getDb(), $id);
    if ($poke === null) {
        sendJson(['error' => 'Le Pokémon ' . $_GET['id'] . " n'existe pas"], 404);
    }else {
        sendJson($poke, 200);
};
}else {
    sendJson(['error' => $_GET['id'] . " n'est pas un int"], 400);
};

