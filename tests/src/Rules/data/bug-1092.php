<?php

namespace Bug1092;

function access_check_in_function_argument(): int {
    $query = \Drupal::entityTypeManager()->getStorage('node')->getQuery();
    $ids = array_keys($query->condition('type', 'article')->accessCheck(FALSE)->execute());
    return $query->count()->execute();
}

function access_check_in_comparison(): array {
    $query = \Drupal::entityTypeManager()->getStorage('node')->getQuery();
    if ($query->condition('type', 'article')->accessCheck(FALSE)->count()->execute() > 0) {
        return [];
    }
    return $query->execute();
}

function no_access_check(): array {
    $query = \Drupal::entityTypeManager()->getStorage('node')->getQuery();
    $ids = array_keys($query->condition('type', 'article')->execute());
    return $query->execute();
}

function new_query_is_still_reported(): array {
    $query = \Drupal::entityQuery('node');
    $ids = array_keys($query->accessCheck(FALSE)->execute());
    return \Drupal::entityQuery('node')->execute();
}
