<?php //templates/Persons/index.php

?>
<ul>
    <?php foreach ($persons as $person): ?>
        <li>
            <?= h($person->name) ?> <?= h($person->surname) ?> - <?= h($person->birthday) ?>
        </li>
        <li>
            <?= h($person->biography) ?>
        </li>
    <?php endforeach; ?>

</ul>