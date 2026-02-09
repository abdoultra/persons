<?php //src/Model/Table/PersonsTable.php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class PersonsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('name', 'Le nom de la planète est requis.')
            ->maxLength('name', 255, 'Le nom de la planète ne peut pas dépasser 255 caractères.');

            //surname
        $validator
            ->notEmptyString('surname', 'Le prénom de la planète est requis.')
            ->maxLength('surname', 255, 'Le prénom de la planète ne peut pas dépasser 255 caractères.');
        //birthdate
        $validator
            ->notEmptyDate('birthday', 'La date de naissance de la planète est requise.')
            ->date('birthday', ['ymd'], 'La date de naissance doit être au format AAAA-MM-JJ.');

        return $validator;
    }
}
