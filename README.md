# YSE Canopy

## Introduction

This module adds a menu named *Canopy* for the pages of Canopy magazine. The
links follow the issue being read: they take the year from the address of the
current page.

| Link | Goes to, on the pages of the 2024 issue |
|---|---|
| Canopy | `/canopy/2024` |
| News Briefs | `/canopy/2024#news-briefs` |
| Stories | `/canopy/2024#stories` |
| Bookshelf | `/canopy/2024/bookshelf` |
| Class Notes | `/canopy/2024/class-notes` |
| In Memoriam | `/canopy/2024/memoriam` |
| Past Issues | `/canopy/issues`, whatever the year |

## Requirements

- Drupal 11.5 or later
- PHP 8.3 or later
- [YSE Menu Plugins](https://github.com/slattery/yse_menu_plugins) 3.0 or
  later, which works out the links
- Published content with the URL aliases in the table above, for each issue

Sites on Drupal 10 should stay on version 1.1.

## Installation

Install as you would any custom Drupal module. If this repository and YSE Menu
Plugins are listed in your project's `composer.json`:

```bash
composer require slattery/yse_canopy:^3.0
drush pm:install yse_canopy
```

Uninstalling removes the links but leaves the empty *Canopy* menu. Delete that
menu before installing the module again, or the installation fails.

## Configuration

There are no settings. Place the *Canopy* menu block, and in the block's
settings:

- Check *Expand all menu links*. Otherwise only the first link shows.
- Limit the block to the pages `/canopy/20*`. The links are wrong on pages
  without a year in the address, which includes `/canopy/issues`.

The links and their order are defined in `yse_canopy.links.menu.yml`. The
*Past Issues* link has the CSS class `btn--menu-item`, for the theme to style.

With the core Help module installed, see also
`/admin/help/topic/yse_canopy.menu`.

## Maintainers

- [slattery](https://github.com/slattery)
