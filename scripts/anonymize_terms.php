<?php

/**
 * @file
 * Rename person taxonomy terms using Fighting Baseball–style names.
 *
 * Run: ddev drush php:script scripts/anonymize_terms.php
 */

use Drupal\taxonomy\Entity\Term;

require __DIR__ . '/fighting_baseball_names.php';

$vocabularies = [
  'change_requesters',
  'change_owners',
  'emergency_contacts',
  'advisors',
  'contributors',
  'delegates',
];

$names = array_values(array_unique(cab_fighting_baseball_names()));
$storage = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
$total = 0;

foreach ($vocabularies as $vid) {
  $tids = $storage->getQuery()
    ->accessCheck(FALSE)
    ->condition('vid', $vid)
    ->sort('tid')
    ->execute();

  $pool = $names;
  // Stable shuffle per vocabulary so re-runs are deterministic-ish but varied.
  mt_srand(crc32($vid . ':cab-fb'));
  shuffle($pool);
  mt_srand();

  if (count($tids) > count($pool)) {
    throw new \RuntimeException(sprintf(
      'Not enough Fighting Baseball names for %s (%d terms, %d names).',
      $vid,
      count($tids),
      count($pool),
    ));
  }

  $i = 0;
  foreach ($tids as $tid) {
    $term = Term::load($tid);
    if (!$term) {
      continue;
    }
    $new_name = $pool[$i];
    $i++;
    if ($term->getName() !== $new_name) {
      $term->setName($new_name);
      $term->save();
      $total++;
      echo "{$vid}/{$tid}: {$new_name}\n";
    }
  }
  echo "Vocabulary {$vid}: {$i} terms\n";
}

echo "Terms renamed: {$total}\n";
