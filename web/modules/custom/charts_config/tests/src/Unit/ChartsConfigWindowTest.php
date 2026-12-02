<?php

namespace Drupal\Tests\charts_config\Unit;

use Drupal\Tests\UnitTestCase;

/**
 * Tests charts_config window and chart alter helpers.
 *
 * @group charts_config
 */
class ChartsConfigWindowTest extends UnitTestCase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    require_once dirname(__DIR__, 3) . '/charts_config.module';
  }

  /**
   * @covers ::charts_config_window_from_max_datetime
   */
  public function testWindowFromMaxDatetimeReturnsNullForEmpty(): void {
    $this->assertNull(charts_config_window_from_max_datetime(NULL));
    $this->assertNull(charts_config_window_from_max_datetime(''));
  }

  /**
   * @covers ::charts_config_window_from_max_datetime
   */
  public function testWindowFromMaxDatetimeBuilds365DayRange(): void {
    $range = charts_config_window_from_max_datetime('2024-06-15T12:00:00');
    $this->assertSame('2023-06-16T12:00:00', $range['min']);
    $this->assertSame('2024-06-15T12:00:00', $range['max']);
  }

  /**
   * @covers ::charts_config_chart_alter
   */
  public function testChartAlterAppliesSharedTypography(): void {
    $element = [];
    charts_config_chart_alter($element, 'some_other_chart');
    $this->assertSame(20, $element['#title_font_size']);
    $this->assertSame('bold', $element['#title_font_weight']);
    $this->assertSame('#004B78', $element['#title_color']);
    $this->assertSame(20, $element['#labels_font_size']);
    $this->assertArrayNotHasKey('#colors', $element);
  }

  /**
   * @covers ::charts_config_chart_alter
   */
  public function testChartAlterAppliesSuccessPalette(): void {
    $element = [];
    charts_config_chart_alter($element, 'duplicate_of_statistics_block_1');
    $this->assertSame('#00954A', $element['#colors'][0]);
  }

  /**
   * @covers ::charts_config_chart_alter
   */
  public function testChartAlterAppliesUrgencyPalette(): void {
    $element = [];
    charts_config_chart_alter($element, 'duplicate_of_statistics_attachment_1');
    $this->assertSame('#FF9A1F', $element['#colors'][0]);
  }

}
