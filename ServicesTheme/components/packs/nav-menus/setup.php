<?
function SetupMenus() {
	register_nav_menus( array(
		'main-menu'      => __( 'القائمة الرئيسية', 'Kayan' ),
	) );
}
add_action('Initialize', 'SetupMenus');
