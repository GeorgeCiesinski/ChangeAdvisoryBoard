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
    require_once dirname(__DIR__, 3) . '/charts_config.module';
    $this->previousTimezone = date_default_timezone_get();
    date_default_timezone_set('America/Toronto');
  }

  /**
   * {@inheritdoc}
   */
  protected function tearDown(): void {
    date_default_timezone_set($this->previousTimezone);
    parent::tearDown();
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
    // UTC storage 12:00 → America/Toronto EDT (UTC-4) = 08:00 local.
    $range = charts_config_window_from_max_datetime('2024-06-15T12:00:00');
    $this->assertSame('2023-06-16T08:00:00', $range['min']);
    $this->assertSame('2024-06-15T08:00:00', $range['max']);
  }

  /**
   * @covers ::charts_config_window_from_max_datetime
   */
  public function testWindowFromMaxDatetimeUsesActiveTimezone(): void {
    date_default_timezone_set('UTC');
    $range = charts_config_window_from_max_datetime('2024-06-15T12:00:00');
    $this->assertSame('2023-06-16T12:00:00', $range['min']);
    $this->assertSame('2024-06-15T12:00:00', $range['max']);
  }

  /**
   * @covers ::charts_config_chart_alter
   */
  public function testChartAlterAppliesSharedTypography(): void {
    $element = [
      'xaxis' => ['#type' => 'chart_xaxis'],
      'yaxis' => ['#type' => 'chart_yaxis'],
    ];
    charts_config_chart_alter($element, 'some_other_chart');
    $this->assertSame(20, $element['#title_font_size']);
    $this->assertSame('bold', $element['#title_font_weight']);
    $this->assertSame('#004B78', $element['#title_color']);
    $this->assertSame(20, $element['#labels_font_size']);
    $this->assertSame(20, $element['xaxis']['#labels_font_size']);
    $this->assertSame(20, $element['yaxis']['#labels_font_size']);
    $this->assertArrayNotHasKey('#colors', $element);
  }

  /**
   * @covers ::charts_config_chart_alter
   * @covers ::charts_config_apply_series_colors
   */
  public function testChartAlterAppliesSuccessSeriesColorsAndOrder(): void {
    $element = [
      'series_pending' => [
        '#type' => 'chart_data',
        '#title' => 'Pending',
        '#data' => [1, 2],
      ],
      'series_unsuccessful' => [
        '#type' => 'chart_data',
        '#title' => 'Unsuccessful',
        '#data' => [0, 1],
      ],
      'series_partial' => [
        '#type' => 'chart_data',
        '#title' => 'Partially Successful',
        '#data' => [1, 0],
      ],
      'series_full' => [
        '#type' => 'chart_data',
        '#title' => 'Fully Successful',
        '#data' => [3, 4],
      ],
      'xaxis' => [
        '#type' => 'chart_xaxis',
        '#labels' => ['2024-Jan', '2024-Feb'],
      ],
    ];

    charts_config_chart_alter($element, 'duplicate_of_statistics_block_1');

    $this->assertSame('#D95A00', $element['series_pending']['#color']);
    $this->assertSame('#FF0000', $element['series_unsuccessful']['#color']);
    $this->assertSame('#00954A', $element['series_full']['#color']);
    $this->assertSame('#9B7F00', $element['series_partial']['#color']);
    $this->assertSame(12, $element['xaxis']['#labels_font_size']);
    $this->assertArrayNotHasKey('#labels_rotation', $element['xaxis']);
    $this->assertSame(420, $element['#height']);
    $this->assertFalse($element['xaxis']['#raw_options']['slantedText']);
    $this->assertSame(2, $element['xaxis']['#raw_options']['maxTextLines']);

    $series_keys = array_values(array_filter(
      array_keys($element),
      static fn(string $key): bool => ($element[$key]['#type'] ?? '') === 'chart_data'
    ));
    // Stacked columns: data order is red → green so the Google legend reads
    // green → red top to bottom (first series is drawn at the stack bottom).
    $this->assertSame(
      ['series_unsuccessful', 'series_pending', 'series_partial', 'series_full'],
      $series_keys
    );
  }

  /**
   * @covers ::charts_config_chart_alter
   * @covers ::charts_config_apply_donut_colors
   */
  public function testChartAlterSortsOutcomeDonutGreenToRed(): void {
    $element = [
      'attachment_2_series' => [
        '#type' => 'chart_data',
        '#title' => 'Amount',
        '#data' => [
          ['Pending', 2],
          ['Unsuccessful', 1],
          ['Fully Successful', 5],
          ['Partially Successful', 1],
        ],
      ],
    ];

    charts_config_chart_alter($element, 'duplicate_of_statistics_attachment_2');

    $this->assertSame(
      [
        ['Fully Successful', 5],
        ['Partially Successful', 1],
        ['Pending', 2],
        ['Unsuccessful', 1],
      ],
      $element['attachment_2_series']['#data']
    );
    $this->assertSame(
      ['#00954A', '#9B7F00', '#D95A00', '#FF0000'],
      $element['#colors']
    );
  }

  /**
   * @covers ::charts_config_chart_alter
   * @covers ::charts_config_apply_donut_colors
   */
  public function testChartAlterSortsUrgencyDonutGreenToRed(): void {
    $element = [
      'attachment_1_series' => [
        '#type' => 'chart_data',
        '#title' => 'Amount',
        '#data' => [
          ['Urgent (Less than 3 days)', 3],
          ['Emergency (Immediate)', 1],
          ['Regular (3 or more days)', 8],
        ],
      ],
    ];

    charts_config_chart_alter($element, 'duplicate_of_statistics_attachment_1');

    $this->assertSame(
      [
        ['Regular (3 or more days)', 8],
        ['Urgent (Less than 3 days)', 3],
        ['Emergency (Immediate)', 1],
      ],
      $element['attachment_1_series']['#data']
    );
    $this->assertSame(
      ['#00954A', '#D95A00', '#FF0000'],
      $element['#colors']
    );
  }

  /**
   * @covers ::charts_config_color_for_label
   */
  public function testColorForLabelIsCaseInsensitive(): void {
    $map = charts_config_success_colors();
    $this->assertSame('#9B7F00', charts_config_color_for_label('  Partially Successful  ', $map));
    $this->assertNull(charts_config_color_for_label('Unknown', $map));
  }

}
