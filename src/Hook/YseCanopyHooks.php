<?php

declare(strict_types=1);

namespace Drupal\yse_canopy\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_canopy.
 */
class YseCanopyHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_canopy') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_canopy.menu']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE Canopy module adds a menu for Canopy magazine. Its links follow the issue being read. See <a href=":topic">Showing the Canopy menu</a> for details.', [':topic' => $topic->toString()]) . '</p>';
  }

}
