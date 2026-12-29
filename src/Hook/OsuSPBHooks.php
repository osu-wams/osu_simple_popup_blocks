<?php

declare(strict_types=1);

namespace Drupal\osu_simple_popup_blocks\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * OSU Simple Popup Blocks Hooks.
 */
class OsuSPBHooks {

  /**
   * Implements hook_form_FORM_ID_alter().
   */
  #[Hook('form_simple_popup_blocks_edit_form_alter')]
  public function sbpEditFormAlter(&$form, FormStateInterface $form_state, $form_id): void {
    $form = $this->setFormOptions($form);
  }

  /**
   * Implements hook_form_FORM_ID_alter().
   */
  #[Hook('form_simple_popup_blocks_alter')]
  public function spbFormAlter(&$form, FormStateInterface $form_state, $form_id): void {
    $form['minimize']['#default_value'] = FALSE;
    $form['overlay']['#default_value'] = FALSE;
    $form['layout']['#default_value'] = 7;
    $form = $this->setFormOptions($form);
  }

  /**
   * Remove form options from the layout.
   *
   * @param array $form
   *   The Form array to update.
   *
   * @return array
   *   The updated Form array.
   */
  private function setFormOptions(array $form): array {
    unset(
      $form['layout']['#options'][0],
      $form['layout']['#options'][1],
      $form['layout']['#options'][5],
      $form['layout']['#options'][6],
      $form['layout']['#options'][8],
      $form['layout']['#options'][9]
    );

    return $form;
  }

}
