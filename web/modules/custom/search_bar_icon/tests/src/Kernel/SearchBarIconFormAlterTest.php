<?php

namespace Drupal\Tests\search_bar_icon\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\KernelTests\KernelTestBase;

/**
 * Tests search block form alterations.
 *
 * @group search_bar_icon
 */
class SearchBarIconFormAlterTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'search',
    'search_bar_icon',
  ];

  /**
   * Asserts placeholder, ligature value, icon class, and aria-label are applied.
   */
  public function testFormAlterAddsPlaceholderAndIconClass(): void {
    $form = [
      'keys' => [
        '#attributes' => [],
      ],
      'actions' => [
        'submit' => [
          '#value' => 'Search',
          '#attributes' => [
            'class' => [],
          ],
        ],
      ],
    ];
    $form_state = new FormState();

    search_bar_icon_form_search_block_form_alter($form, $form_state);

    $this->assertSame('Search', (string) $form['keys']['#attributes']['placeholder']);
    $this->assertSame('search', $form['actions']['submit']['#value']);
    $this->assertContains('material-symbols-rounded', $form['actions']['submit']['#attributes']['class']);
    $this->assertSame('Search', (string) $form['actions']['submit']['#attributes']['aria-label']);
  }

}
