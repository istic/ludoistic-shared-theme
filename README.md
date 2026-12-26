# Ludoistic theme

One look for every larp site on Ludoistic, with a stylesheet per game. It's a child of WordPress's Ipsum theme, so Ipsum has to be installed too.

## Install

1. In Network Admin, upload `ludoistic.zip` from the [latest release](https://github.com/istic/ludoistic-shared-theme/releases/latest) under Themes. If you clone this repository instead, the folder in `wp-content/themes` has to be called `ludoistic`.
2. In Network Admin, enable Ludoistic for the network.
3. On each game's site, activate it under Appearance, then choose the game under Settings, General, "Game look".

Menus carry over from Ipsum. Changes made to Ipsum in the Site Editor don't, but they come back if you switch back to it.

## Add a game

Add `games/<name>.css`. The comment at the top describes the game, and every line in it is optional except the name:

```css
/*
Game Name: Death unto Darkness
Adobe Fonts Kit: iqo5mpn
Footer Notice: &copy; <a href="https://example.com">Somebody</a>
Footer Pages: colophon, legal
*/
:root {
    --game-heading-font: fleisch-wolf, sans-serif;
}
```

`Footer Pages` lists page slugs. Any that don't exist on the site are left out. The top of `style.css` lists the fonts and colours a game can change. Wiki banner pictures, such as `.systemmap-background`, go in the game's file too.

## Shortcodes

`[year]` shows the current year, in pages and in a game's `Footer Notice`.

## What replaces what in Ipsum

The files in `patterns` use Ipsum's own pattern names, which is how they take the place of its header, footer, phone menu and floating search. After an Ipsum update, check those four still show.

WordPress remembers a theme's patterns until its version changes, so raise `Version` in `style.css` whenever you change them.

## Work on it

```bash
composer install
pre-commit install
```

`composer test` checks the theme in a throwaway WordPress. It needs an empty database, set with `DB_NAME`, `DB_USER`, `DB_PASSWORD` and `DB_HOST`. `composer format` tidies the PHP.

To release, raise `Version` in `style.css`, merge it, then run the "[Release] Publish the theme" workflow.
