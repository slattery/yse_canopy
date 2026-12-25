<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_canopy\Kernel;

use Drupal\Core\Config\PreExistingConfigException;
use Drupal\KernelTests\KernelTestBase;
use Drupal\system\Entity\Menu;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests installing and uninstalling the module.
 */
#[Group('yse_canopy')]
#[RunTestsInSeparateProcesses]
class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'path_alias', 'yse_menu_plugins'];

  /**
   * Tests that the module adds its menu, and leaves it when uninstalled.
   */
  public function testInstallUninstall(): void {
    $this->installEntitySchema('user');
    $this->installEntitySchema('path_alias');
    $this->installSchema('user', ['users_data']);

    $this->container->get('module_installer')->install(['yse_canopy']);
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('yse_canopy'));
    $this->assertSame('Canopy', Menu::load('canopy')?->label());
    $this->assertSame(7, (int) \Drupal::service('plugin.manager.menu.link')->countMenuLinks('canopy'));

    \Drupal::service('module_installer')->uninstall(['yse_canopy']);
    $this->assertFalse(\Drupal::moduleHandler()->moduleExists('yse_canopy'));
    $this->assertSame(0, (int) \Drupal::service('plugin.manager.menu.link')->countMenuLinks('canopy'));

    // The menu stays, and has to be deleted before installing again.
    $this->assertNotNull(Menu::load('canopy'));
    try {
      \Drupal::service('module_installer')->install(['yse_canopy']);
      $this->fail('The module installed although its menu already exists.');
    }
    catch (PreExistingConfigException) {
      Menu::load('canopy')->delete();
    }
    \Drupal::service('module_installer')->install(['yse_canopy']);
    $this->assertNotNull(Menu::load('canopy'));
  }

}
