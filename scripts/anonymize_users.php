<?php

/**
 * @file
 * Anonymize users into local demo accounts and clear SAML authmap rows.
 *
 * Non-admin accounts get Fighting Baseball–style names (username + display).
 * Every account gets a unique random password so the public sandbox cannot be
 * logged into with a shared guessable secret. The admin password is printed
 * once for the operator; use `ddev drush uli` for one-time login links.
 *
 * Run: ddev drush php:script scripts/anonymize_users.php
 */

use Drupal\user\Entity\User;

require __DIR__ . '/fighting_baseball_names.php';

/**
 * Build a Drupal-safe username from a display name.
 */
function cab_username_from_display(string $display): string {
  $slug = strtolower(trim($display));
  $slug = preg_replace('/[^a-z0-9]+/', '.', $slug) ?? $slug;
  $slug = trim($slug, '.');
  // Drupal username max length is 60.
  return substr($slug, 0, 60);
}

/**
 * Cryptographically random password (hex, length chars).
 */
function cab_random_password(int $length = 40): string {
  return substr(bin2hex(random_bytes((int) ceil($length / 2))), 0, $length);
}

$database = \Drupal::database();
if ($database->schema()->tableExists('authmap')) {
  $deleted = $database->delete('authmap')->execute();
  echo "Cleared authmap rows: {$deleted}\n";
}

$storage = \Drupal::entityTypeManager()->getStorage('user');
$uids = $storage->getQuery()->accessCheck(FALSE)->condition('uid', 0, '>')->sort('uid')->execute();

$pool = array_values(array_unique(cab_fighting_baseball_names()));
mt_srand(crc32('users:cab-fb'));
shuffle($pool);
mt_srand();

$used_names = ['admin' => TRUE];
$name_index = 0;
$updated = 0;
$admin_password = NULL;

foreach ($uids as $uid) {
  /** @var \Drupal\user\UserInterface|null $user */
  $user = User::load($uid);
  if (!$user) {
    continue;
  }

  if ((int) $uid === 1) {
    $name = 'admin';
    $mail = 'admin@example.com';
    $display = 'Site Admin';
    $admin_password = cab_random_password(40);
    $password = $admin_password;
  }
  else {
    if ($name_index >= count($pool)) {
      throw new \RuntimeException('Not enough Fighting Baseball names for all users.');
    }
    $display = $pool[$name_index++];
    $base = cab_username_from_display($display);
    $name = $base;
    $suffix = 2;
    while (isset($used_names[$name])) {
      $name = substr($base, 0, 55) . '.' . $suffix;
      $suffix++;
    }
    $mail = $name . '@example.com';
    $password = cab_random_password(40);
  }

  $used_names[$name] = TRUE;

  $user->setUsername($name);
  $user->setEmail($mail);
  // Clear original signup email (often workplace domain) from the init column.
  $user->set('init', $mail);
  $user->setPassword($password);
  if ($user->hasField('field_display_name')) {
    $user->set('field_display_name', $display);
  }
  $user->save();
  $updated++;
  echo "Updated uid {$uid}: {$name} ({$display}) <{$mail}>\n";
}

echo "Users anonymized: {$updated}\n";
echo "Non-admin passwords: unique random (not printed; accounts are not for public login).\n";
if ($admin_password !== NULL) {
  echo "Admin password (store securely; not committed anywhere): {$admin_password}\n";
  echo "Prefer one-time login: ddev drush uli\n";
}
