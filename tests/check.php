<?php

/**
 * Checks the theme against a WordPress site that has it active and a page called "Colophon":
 * wp eval-file tests/check.php
 *
 * It switches the site's game look while it runs, then puts it back.
 */
$failed = 0;
$check = function (string $what, bool $passed) use (&$failed): void {
    echo ($passed ? 'ok    ' : 'FAIL  ').$what."\n";
    $failed += $passed ? 0 : 1;
};
$footer = fn (): string => do_blocks('<!-- wp:template-part {"slug":"footer","theme":"ludoistic"} /-->');
$before = get_option('ludoistic_game', '');

try {
    $games = ludoistic_games();
    $check('lists the games by name', ($games['dud']['name'] ?? '') === 'Death unto Darkness' && ($games['forsaken']['name'] ?? '') === 'Forsaken');

    update_option('ludoistic_game', 'dud');
    $check('uses the chosen game', (ludoistic_game()['slug'] ?? '') === 'dud');
    $check('loads its Adobe Fonts kit and stylesheet', count(preg_grep('#use\.typekit\.net/iqo5mpn\.css|games/dud\.css#', ludoistic_game_styles())) === 2);
    $html = $footer();
    $check('shows the game\'s notice in the footer', str_contains($html, 'href="https://www.games-workshop.com"'));
    $check('links footer pages that exist', str_contains($html, '>Colophon</a>'));
    $check('leaves out footer pages that do not', ! str_contains($html, 'legal'));

    update_option('ludoistic_game', 'forsaken');
    $check('changes with the game', str_contains(implode(ludoistic_game_styles()), 'vcd3usu') && str_contains(ludoistic_footer_text(), 'Carcosa Dreams') && ! str_contains(ludoistic_footer_text(), 'games-workshop'));

    foreach (['../../wp-config', 'nothing', ['dud']] as $bad) {
        update_option('ludoistic_game', $bad);
        $check('ignores '.json_encode($bad), ludoistic_game() === null && ludoistic_game_styles() === []);
    }

    $check('drops a second heading on the front page', ludoistic_hide_repeated_title('<h1>Main Page</h1>', '<h1 class="x">Death</h1>', true) === '');
    $check('keeps the title if it is the only heading', ludoistic_hide_repeated_title('<h1>Forsaken</h1>', '<p>Hello</p>', true) !== '');
    $check('drops the same heading twice on any page', ludoistic_hide_repeated_title('<h1>Colophon</h1>', '<div><h1 class="x"> <b>Colophon</b></h1></div>', false) === '');
    $check('keeps a title that differs from the page\'s own heading', ludoistic_hide_repeated_title('<h1>Rules</h1>', '<h1>Combat</h1>', false) !== '');

    $check('puts search in the header', str_contains(do_blocks('<!-- wp:template-part {"slug":"header","theme":"ludoistic"} /-->'), 'type="search"'));
    $check('has no floating search', ! str_contains(do_blocks('<!-- wp:template-part {"slug":"search-bar","theme":"ludoistic"} /-->'), 'type="search"'));
    $check('puts the year in page text', str_contains(apply_filters('the_content', '<!-- wp:paragraph --><p>&copy; [year]</p><!-- /wp:paragraph -->'), ' '.wp_date('Y').'</p>'));
    $check('puts the year in a game\'s notice', ludoistic_footer_text(['notice' => '&copy; [year] Us']) === '&copy; '.wp_date('Y').' Us');
    wp_update_post(['ID' => get_page_by_path('colophon')->ID, 'post_title' => 'Colophon [year]']);
    $check('leaves page titles alone in the footer', str_contains(ludoistic_footer_text(['pages' => ['colophon']]), '>Colophon [year]</a>'));
    wp_update_post(['ID' => get_page_by_path('colophon')->ID, 'post_title' => 'Colophon']);
    $fonts = wp_get_global_settings(['typography', 'fontFamilies', 'theme']);
    $check('keeps Ipsum\'s own fonts', count($fonts) >= 7);
} finally {
    update_option('ludoistic_game', $before);
}
exit($failed ? 1 : 0);
