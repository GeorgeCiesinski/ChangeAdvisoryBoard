<?php

namespace Drupal\Tests\ckeditor_config\Kernel;

use Drupal\ckeditor5\Plugin\CKEditor5PluginDefinition;
use Drupal\KernelTests\KernelTestBase;

/**
 * Tests CKEditor 5 table plugin config overrides.
 *
 * @group ckeditor_config
 */
class CkeditorConfigAlterTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'editor',
    'filter',
    'ckeditor5',
    'ckeditor_config',
  ];

  /**
   * Asserts default table headings are set on the table plugin.
   */
  public function testTablePluginDefaultHeadings(): void {
    $definition = new CKEditor5PluginDefinition([
      'id' => 'ckeditor5_table',
      'ckeditor5' => [
        'plugins' => [],
        'config' => [
          'table' => [],
        ],
      ],
      'drupal' => [
        'label' => 'Table',
        'elements' => FALSE,
      ],
    ]);

    $plugin_definitions = [
      'ckeditor5_table' => $definition,
    ];

    ckeditor_config_ckeditor5_plugin_info_alter($plugin_definitions);

    $config = $plugin_definitions['ckeditor5_table']->toArray()['ckeditor5']['config']['table']['defaultHeadings'];
    $this->assertSame(['rows' => 1, 'columns' => 0], $config);
  }

}
