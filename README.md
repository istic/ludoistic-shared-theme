# Ludoistic theme

One look for every larp site on Ludoistic, with a stylesheet per game. It's a child of WordPress's Ipsum theme, so Ipsum has to be installed too.

## Install

1. Put these files in `wp-content/themes/ludoistic`. The folder has to have that name.
2. In Network Admin, under Themes, enable Ludoistic.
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

## What replaces what in Ipsum

The files in `patterns` use Ipsum's own pattern names, which is how they take the place of its header, footer, phone menu and floating search. After an Ipsum update, check those four still show.

WordPress remembers a theme's patterns until its version changes, so raise `Version` in `style.css` whenever you change them.

## Check it

On a site with the theme active and a page called "Colophon":

```bash
wp eval-file wp-content/themes/ludoistic/tests/check.php --url=<site>
```
