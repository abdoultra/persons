<?php //src/Model/Entity/Person.php

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Person extends Entity
{
    protected array $_accessible = [
        '*' => true,
        'id' => false
    ];
}
