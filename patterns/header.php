<?php
/**
 * Title: Game bar
 * Slug: ipsum/header-default
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Site name, menu and search in one bar. Takes the place of Ipsum's header.
 */
?>
<!-- wp:group {"className":"game-bar","layout":{"type":"default"}} -->
<div class="wp-block-group game-bar"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","fontSize":"small","layout":{"type":"flex","justifyContent":"right"},"ariaLabel":"<?php esc_attr_e('Primary', 'ludoistic'); ?>"} /-->

<!-- wp:search {"label":"<?php esc_attr_e('Search', 'ludoistic'); ?>","showLabel":false,"placeholder":"<?php esc_attr_e('Search', 'ludoistic'); ?>","buttonText":"<?php esc_attr_e('Search', 'ludoistic'); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
