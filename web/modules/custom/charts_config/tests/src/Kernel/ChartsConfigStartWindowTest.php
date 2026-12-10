<?php

namespace Drupal\Tests\charts_config\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;

/**
 * Tests the change-request start window query helper.
 *
 * @group charts_config
 */
class ChartsConfigStartWindowTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'node',
    'field',
    'text',
    'datetime',
    'datetime_range',
    'charts_config',
  ];

  /**
   * Previous default timezone, restored after each test.
   *
   * @var string
   */
  private string $previousTimezone;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->previousTimezone = date_default_timezone_get();
    date_default_timezone_set('America/Toronto');
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installConfig(['node']);
    $this->installSchema('node', ['node_access']);

    NodeType::create([
      'type' => 'change_request',
      'name' => 'Change Request',
    ])->save();

    // Minimal field table used by charts_config_change_request_start_window().
    $schema = $this->container->get('database')->schema();
    $schema->createTable('node__field_date_and_time', [
      'fields' => [
        'bundle' => ['type' => 'varchar_ascii', 'length' => 128, 'not null' => TRUE, 'default' => ''],
        'deleted' => ['type' => 'int', 'size' => 'tiny', 'not null' => TRUE, 'default' => 0],
        'entity_id' => ['type' => 'int', 'unsigned' => TRUE, 'not null' => TRUE],
        'revision_id' => ['type' => 'int', 'unsigned' => TRUE, 'not null' => TRUE],
        'langcode' => ['type' => 'varchar_ascii', 'length' => 32, 'not null' => TRUE, 'default' => ''],
        'delta' => ['type' => 'int', 'unsigned' => TRUE, 'not null' => TRUE],
        'field_date_and_time_value' => ['type' => 'varchar', 'length' => 20, 'not null' => FALSE],
        'field_date_and_time_end_value' => ['type' => 'varchar', 'length' => 20, 'not null' => FALSE],
      ],
      'primary key' => ['entity_id', 'deleted', 'delta', 'langcode'],
    ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function tearDown(): void {
    date_default_timezone_set($this->previousTimezone);
    parent::tearDown();
  }

  /**
   * Asserts NULL when no published change requests exist.
   */
  public function testWindowIsNullWithoutNodes(): void {
    $this->assertNull(charts_config_change_request_start_window());
  }

  /**
   * Asserts the window ends at the latest published start datetime.
   */
  public function testWindowUsesLatestPublishedStart(): void {
    $node = Node::create([
      'type' => 'change_request',
      'title' => 'CR-1',
      'status' => 1,
    ]);
    $node->save();

    $this->container->get('database')->insert('node__field_date_and_time')
      ->fields([
        'bundle' => 'change_request',
        'deleted' => 0,
        'entity_id' => $node->id(),
        'revision_id' => $node->getRevisionId(),
        'langcode' => $node->language()->getId(),
        'delta' => 0,
        'field_date_and_time_value' => '2024-06-15T12:00:00',
        'field_date_and_time_end_value' => '2024-06-15T13:00:00',
      ])
      ->execute();

    $range = charts_config_change_request_start_window();
    // UTC storage converted to America/Toronto (EDT, UTC-4).
    $this->assertSame('2023-06-16T08:00:00', $range['min']);
    $this->assertSame('2024-06-15T08:00:00', $range['max']);
  }

  /**
   * Asserts future-dated starts are excluded from the MAX window end.
   */
  public function testWindowIgnoresFutureStarts(): void {
    $past = Node::create([
      'type' => 'change_request',
      'title' => 'CR-past',
      'status' => 1,
    ]);
    $past->save();
    $future = Node::create([
      'type' => 'change_request',
      'title' => 'CR-future',
      'status' => 1,
    ]);
    $future->save();

    $this->container->get('database')->insert('node__field_date_and_time')
      ->fields([
        'bundle' => 'change_request',
        'deleted' => 0,
        'entity_id' => $past->id(),
        'revision_id' => $past->getRevisionId(),
        'langcode' => $past->language()->getId(),
        'delta' => 0,
        'field_date_and_time_value' => '2024-06-15T12:00:00',
        'field_date_and_time_end_value' => '2024-06-15T13:00:00',
      ])
      ->execute();
    $this->container->get('database')->insert('node__field_date_and_time')
      ->fields([
        'bundle' => 'change_request',
        'deleted' => 0,
        'entity_id' => $future->id(),
        'revision_id' => $future->getRevisionId(),
        'langcode' => $future->language()->getId(),
        'delta' => 0,
        'field_date_and_time_value' => '2099-01-01T00:00:00',
        'field_date_and_time_end_value' => '2099-01-01T01:00:00',
      ])
      ->execute();

    $range = charts_config_change_request_start_window();
    $this->assertSame('2024-06-15T08:00:00', $range['max']);
  }

}
