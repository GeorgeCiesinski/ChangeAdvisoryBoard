<?php

namespace Drupal\Tests\custom_form_validation\Unit;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Tests\UnitTestCase;

/**
 * Tests bracket validation helpers.
 *
 * @group custom_form_validation
 */
class ValidateNoBracketsTest extends UnitTestCase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    require_once dirname(__DIR__, 3) . '/custom_form_validation.module';
  }

  /**
   * @covers ::custom_form_validation_validate_no_brackets
   */
  public function testAcceptsStringsWithoutBrackets(): void {
    $form_state = $this->createMock(FormStateInterface::class);
    $form_state->expects($this->never())->method('setErrorByName');

    $this->assertTrue(
      custom_form_validation_validate_no_brackets('title', 'Plain text', $form_state)
    );
  }

  /**
   * @covers ::custom_form_validation_validate_no_brackets
   */
  public function testRejectsStringsWithBrackets(): void {
    $form_state = $this->createMock(FormStateInterface::class);
    $form_state->expects($this->once())
      ->method('setErrorByName')
      ->with('title', $this->anything());

    $this->assertFalse(
      custom_form_validation_validate_no_brackets('title', 'Bad (value)', $form_state)
    );
  }

  /**
   * @covers ::custom_form_validation_validate_no_brackets
   */
  public function testRejectsNestedBracketValues(): void {
    $form_state = $this->createMock(FormStateInterface::class);
    $form_state->expects($this->once())
      ->method('setErrorByName')
      ->with('body', $this->anything());

    $this->assertFalse(
      custom_form_validation_validate_no_brackets('body', [['ok'], ['no)']], $form_state)
    );
  }

  /**
   * @covers ::custom_form_validation_validate_no_brackets
   */
  public function testRejectsAutocreateEntityLabelsWithBrackets(): void {
    $entity = $this->createMock(EntityInterface::class);
    $entity->expects($this->once())
      ->method('label')
      ->willReturn('John(IT)');

    $form_state = $this->createMock(FormStateInterface::class);
    $form_state->expects($this->once())
      ->method('setErrorByName')
      ->with('field_advisors', $this->anything());

    $this->assertFalse(
      custom_form_validation_validate_no_brackets(
        'field_advisors',
        ['entity' => $entity],
        $form_state
      )
    );
  }

  /**
   * @covers ::custom_form_validation_validate_no_brackets
   */
  public function testAcceptsAutocreateEntityLabelsWithoutBrackets(): void {
    $entity = $this->createMock(EntityInterface::class);
    $entity->expects($this->once())
      ->method('label')
      ->willReturn('Jane Doe');

    $form_state = $this->createMock(FormStateInterface::class);
    $form_state->expects($this->never())->method('setErrorByName');

    $this->assertTrue(
      custom_form_validation_validate_no_brackets(
        'field_advisors',
        ['entity' => $entity],
        $form_state
      )
    );
  }

}
