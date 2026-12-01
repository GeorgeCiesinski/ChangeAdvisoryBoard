<?php

/**
 * @file
 * Populate change_request titles and free-text fields with realistic demo copy.
 *
 * List/boolean/datetime and vote fields are left intact so charts still work.
 * Person taxonomy references keep their TIDs (rename terms separately).
 *
 * Run: ddev drush php:script scripts/anonymize_change_requests.php
 */

use Drupal\node\Entity\Node;

require __DIR__ . '/change_request_templates.php';

$titles = cab_change_request_titles();
$decision_makers = cab_change_request_decision_makers();

$storage = \Drupal::entityTypeManager()->getStorage('node');
$nids = $storage->getQuery()
  ->accessCheck(FALSE)
  ->condition('type', 'change_request')
  ->sort('nid')
  ->execute();

$updated = 0;
$index = 0;
foreach ($nids as $nid) {
  /** @var \Drupal\node\NodeInterface|null $node */
  $node = Node::load($nid);
  if (!$node) {
    continue;
  }

  $title = $titles[$index % count($titles)];
  $decision_maker = $decision_makers[$index % count($decision_makers)];
  $index++;

  $dirty = FALSE;
  if ($node->getTitle() !== $title) {
    $node->setTitle($title);
    $dirty = TRUE;
  }

  if ($node->hasField('field_request_id')) {
    $request_id = 'CR-' . $nid;
    $current = (string) $node->get('field_request_id')->value;
    if ($current !== $request_id) {
      $node->set('field_request_id', $request_id);
      $dirty = TRUE;
    }
  }

  $field_values = cab_change_request_field_values((int) $nid, $title, $decision_maker);
  foreach ($field_values as $field_name => $placeholder) {
    if (!$node->hasField($field_name) || $node->get($field_name)->isEmpty()) {
      continue;
    }
    $item = $node->get($field_name)->first();
    if (!$item) {
      continue;
    }
    $values = $item->getValue();
    if (!array_key_exists('value', $values)) {
      continue;
    }
    if ((string) $values['value'] !== $placeholder) {
      $values['value'] = $placeholder;
      $node->set($field_name, $values);
      $dirty = TRUE;
    }
  }

  if ($dirty) {
    $node->save();
    $updated++;
    echo "Updated node {$nid}: {$title}\n";
  }
}

echo "Change requests anonymized: {$updated} / " . count($nids) . "\n";
