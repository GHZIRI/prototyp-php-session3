<?php
require_once 'connexion.php';
require_once 'article.php';

$model = new Article($pdo);

echo '<div style="display:flex; gap:10px;">';

foreach ($model->all() as $a) {
    echo '<div style="border:1px solid; padding:10px; border-radius:5px;">';
    echo '<h4>' . $a['title'] . '</h4>';
    echo '<p>' . $a['contenu'] . '</p>';
    echo '</div>';
}

echo '</div>';
?>