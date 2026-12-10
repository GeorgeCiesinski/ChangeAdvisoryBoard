<?php

namespace Drupal\Tests\custom_form_validation\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\NodeType;

/**
 * Tests that validation is attached to change-request forms.
 *
 * @group custom_form_validation
 */
class CustomFormValidationFormAlterTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'node',
    'field',
    'text',
    'filter',
    'custom_form_validation',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installConfig(['node']);

    NodeType::create([
      'type' => 'change_request',
      'name' => 'Change Request',
    ])->save();
  }

  /**
   * Asserts the add form receives the custom validate handler.
   */
  public function testAddFormReceivesValidateHandler(): void {
    $form = [];
    $form_state = new FormState();
    custom_form_validation_form_alter($form, $form_state, 'node_change_request_form');
    $this->assertContains('custom_form_validation_custom_validation', $form['#validate']);
  }

  /**
   * Asserts the edit form receives the custom validate handler.
   */
  public function testEditFormReceivesValidateHandler(): void {
    $form = [];
    $form_state = new FormState();
    custom_form_validation_form_alter($form, $form_state, 'node_change_request_edit_form');
    $this->assertContains('custom_form_validation_custom_validation', $form['#validate']);
  }

  /**
   * Asserts unrelated forms are left alone.
   */
  public function testOtherFormsAreUnchanged(): void {
    $form = [];
    $form_state = new FormState();
    custom_form_validation_form_alter($form, $form_state, 'node_article_form');
    $this->assertArrayNotHasKey('#validate', $form);
  }

}
