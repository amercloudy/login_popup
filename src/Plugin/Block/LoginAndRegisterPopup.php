<?php

/**
 * @file
 * Contains \Drupal\login_popup\Plugin\Block\RegisterFormPopup.
 */

namespace Drupal\login_popup\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Url;
use Drupal\user\Plugin\views\filter\Current;


/**
 * Provides a 'LoginAndRegisterPopup' block.
 *
 * @Block(
 *  id = "login_register_form_popup",
 *  admin_label = @Translation("Login And Register Form popup"),
 * )
 */
class LoginAndRegisterPopup extends BlockBase {


  /**
   * {@inheritdoc}
   */
  public function build() {
    $url_register = Url::fromRoute('user.register');
    $url_login = Url::fromRoute('user.login');
    $link_options = array(
      'attributes' => array(
        'class' => array(
          'use-ajax',
          'login-popup-form',
        ),
        'data-dialog-type' => 'modal',
      ),
    );
    $url_register->setOptions($link_options);
    $url_login->setOptions($link_options);
    $link_register = \Drupal::l(t('Register'), $url_register);
    $link_login = \Drupal::l(t('Log in'), $url_login);
    $build = [];
    if (\Drupal::currentUser()->isAnonymous()) {
      $build['login_register_popup_block']['#markup'] = '<div class="Login-Register-popup-link"><span>' . $link_login . '</span> <span>' . $link_register . '</span></div>';
    }
      $build['login_register_popup_block']['#attached']['library'][] = 'core/drupal.dialog.ajax';

    return $build;
  }

}
