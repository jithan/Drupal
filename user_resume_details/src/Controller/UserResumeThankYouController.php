<?php

namespace Drupal\user_resume_details\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Provides a controller for the "Thank You" page.
 */
class UserResumeThankYouController extends ControllerBase {

  /**
   * Displays the "Thank You" page.
   *
   * @return array
   *   A renderable array containing the thank you message.
   */
  public function thankYou() {
    return [
      '#markup' => $this->t('Thank you, your resume is submitted.'),
    ];
  }

}
