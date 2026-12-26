<?php

/**
 * Gives each site its game's fonts, banners and footer.
 *
 * Everything about a game is in its stylesheet in the games folder.
 */

/**
 * The games that have a stylesheet.
 *
 * @return array<string, array{slug: string, name: string, kit: string, notice: string, pages: list<string>}>
 */
function ludoistic_games(): array
{
    static $games = null;

    if ($games === null) {
        $games = [];

        foreach (glob(get_stylesheet_directory().'/games/*.css') ?: [] as $file) {
            $slug = basename($file, '.css');
            $game = get_file_data($file, [
                'name' => 'Game Name',
                'kit' => 'Adobe Fonts Kit',
                'notice' => 'Footer Notice',
                'pages' => 'Footer Pages',
            ]);
            $games[$slug] = ['slug' => $slug, 'name' => $game['name'] ?: $slug, 'pages' => wp_parse_list($game['pages'])] + $game;
        }
    }

    return $games;
}

/** @return array{slug: string, name: string, kit: string, notice: string, pages: list<string>}|null */
function ludoistic_game(): ?array
{
    $slug = get_option('ludoistic_game', '');

    return is_string($slug) ? (ludoistic_games()[$slug] ?? null) : null;
}

/** @return array<string, string> stylesheet addresses by handle */
function ludoistic_game_styles(): array
{
    $game = ludoistic_game();

    if ($game === null) {
        return [];
    }

    return array_filter([
        'ludoistic-fonts' => $game['kit'] ? 'https://use.typekit.net/'.rawurlencode($game['kit']).'.css' : '',
        'ludoistic-game' => get_theme_file_uri("games/{$game['slug']}.css"),
    ]);
}

add_action('wp_enqueue_scripts', function (): void {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('ludoistic', get_stylesheet_uri(), ['ipsum-style'], $version);

    foreach (ludoistic_game_styles() as $handle => $address) {
        wp_enqueue_style($handle, $address, ['ludoistic'], $handle === 'ludoistic-fonts' ? null : $version);
    }
}, 11);

add_action('after_setup_theme', function (): void {
    add_editor_style(['style.css', ...array_values(ludoistic_game_styles())]);
}, 11);

add_action('admin_init', function (): void {
    register_setting('general', 'ludoistic_game', [
        'type' => 'string',
        'default' => '',
        'sanitize_callback' => fn ($slug): string => is_string($slug) && isset(ludoistic_games()[$slug]) ? $slug : '',
    ]);
    add_settings_field('ludoistic_game', __('Game look', 'ludoistic'), function (): void {
        $current = ludoistic_game()['slug'] ?? '';
        echo '<select name="ludoistic_game" id="ludoistic_game"><option value="">'.esc_html__('Plain', 'ludoistic').'</option>';

        foreach (ludoistic_games() as $slug => $game) {
            printf('<option value="%s"%s>%s</option>', esc_attr($slug), selected($slug, $current, false), esc_html($game['name']));
        }
        echo '</select>';
    }, 'general', 'default', ['label_for' => 'ludoistic_game']);
});

/** Leaves out the title above a page that repeats it, and "Main Page" above a front page with its own heading. */
function ludoistic_hide_repeated_title(string $title, string $content, bool $isFrontPage): string
{
    if (! preg_match('#<h1[\s>].*?</h1>#is', $content, $heading)) {
        return $title;
    }
    $text = fn (string $html): string => trim(html_entity_decode(wp_strip_all_tags($html)));

    return $isFrontPage || $text($heading[0]) === $text($title) ? '' : $title;
}
add_filter('render_block_core/post-title', function (string $title): string {
    $isThisPage = is_page() && get_the_ID() === get_queried_object_id();

    return $isThisPage ? ludoistic_hide_repeated_title($title, get_post()->post_content, is_front_page()) : $title;
}, 5); // Before the wiki importer adds its breadcrumbs, which should stay.

/**
 * The footer's text: the game's notice, then links to its pages.
 *
 * @param  array{notice?: string, pages?: list<string>}|null  $game  the site's own game if left out
 */
function ludoistic_footer_text(?array $game = null): string
{
    $game ??= ludoistic_game();
    // WordPress runs shortcodes before it adds patterns, so the notice's have to run here.
    $parts = [do_shortcode(wp_kses_post($game['notice'] ?? '')) ?: '&copy; '.esc_html(get_bloginfo('name'))];

    foreach ($game['pages'] ?? [] as $slug) {
        $page = get_page_by_path($slug);

        if ($page && $page->post_status === 'publish') {
            $parts[] = sprintf('<a href="%s">%s</a>', esc_url(get_permalink($page)), esc_html(get_the_title($page)));
        }
    }

    return implode(' &bull; ', $parts);
}

/** This year, for copyright lines: [year] */
function ludoistic_year(): string
{
    return wp_date('Y');
}
if (! shortcode_exists('year')) {
    add_shortcode('year', 'ludoistic_year');
}
