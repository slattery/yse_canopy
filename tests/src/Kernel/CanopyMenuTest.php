<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_canopy\Kernel;

use Drupal\Component\Utility\Html;
use Drupal\KernelTests\KernelTestBase;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

/**
 * Tests the links of the Canopy menu.
 */
#[Group('yse_canopy')]
#[RunTestsInSeparateProcesses]
class CanopyMenuTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'filter',
    'text',
    'node',
    'path',
    'path_alias',
    'block',
    'yse_menu_plugins',
    'yse_canopy',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installEntitySchema('path_alias');
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['system', 'user', 'filter', 'node', 'yse_canopy']);
    NodeType::create(['type' => 'page', 'name' => 'Page'])->save();
    $this->setUpCurrentUser([], ['access content']);
    foreach (['2023', '2024'] as $year) {
      $this->createPage("/canopy/$year");
      foreach (['bookshelf', 'class-notes', 'memoriam'] as $section) {
        $this->createPage("/canopy/$year/$section");
      }
    }
    $this->createPage('/canopy/issues');
    $this->container->get('plugin.manager.menu.link')->rebuild();
  }

  /**
   * Creates a published node with a path alias.
   */
  protected function createPage(string $alias): void {
    Node::create([
      'type' => 'page',
      'title' => $alias,
      'status' => 1,
      'path' => ['alias' => $alias],
    ])->save();
  }

  /**
   * Renders the Canopy menu block as it appears on a page.
   *
   * @return array<string, string>
   *   The link addresses, keyed by link text.
   */
  protected function getMenuLinks(string $path, bool $expand = TRUE): array {
    $request = Request::create($path);
    $request->setSession(new Session(new MockArraySessionStorage()));
    $this->container->get('request_stack')->push($request);
    $block = $this->container->get('plugin.manager.block')
      ->createInstance('system_menu_block:canopy', ['expand_all_items' => $expand]);
    $build = $block->build();
    $html = (string) $this->container->get('renderer')->renderInIsolation($build);
    $this->container->get('request_stack')->pop();
    $links = [];
    foreach (Html::load($html)->getElementsByTagName('a') as $link) {
      $links[$link->textContent] = $link->getAttribute('href');
    }
    return $links;
  }

  /**
   * Returns the links expected for the issue of one year.
   */
  protected function getExpectedLinks(string $year): array {
    return [
      'Canopy' => "/canopy/$year",
      'News Briefs' => "/canopy/$year#news-briefs",
      'Stories' => "/canopy/$year#stories",
      'Bookshelf' => "/canopy/$year/bookshelf",
      'Class Notes' => "/canopy/$year/class-notes",
      'In Memoriam' => "/canopy/$year/memoriam",
      'Past Issues' => '/canopy/issues',
    ];
  }

  /**
   * Tests that the links follow the year in the address, and their order.
   */
  public function testLinksFollowYear(): void {
    $this->assertSame($this->getExpectedLinks('2023'), $this->getMenuLinks('/canopy/2023'));
    $this->assertSame($this->getExpectedLinks('2024'), $this->getMenuLinks('/canopy/2024/class-notes'));
  }

  /**
   * Tests that the sections only show if the block expands all links.
   */
  public function testCollapsedMenu(): void {
    $this->assertSame(['Canopy' => '/canopy/2023'], $this->getMenuLinks('/canopy/2023', FALSE));
  }

  /**
   * Tests that Past Issues is styled as a button.
   */
  public function testPastIssuesClass(): void {
    $link = $this->container->get('plugin.manager.menu.link')->createInstance('yse_canopy.past_issues');
    $this->assertSame(['btn--menu-item'], $link->getUrlObject()->getOption('attributes')['class']);
  }

}
