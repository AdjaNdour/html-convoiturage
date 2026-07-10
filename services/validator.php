<?php

function required($field, &$value, array &$errors){
    $value = isset($_POST[$field]) ? trim($_POST[$field]) : '';
    if (empty($value)) {
        $errors[] = "Le champ $field est requis.";
    }
}