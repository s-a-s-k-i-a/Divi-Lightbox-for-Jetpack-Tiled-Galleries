<?php
/**
 * Divi Lightbox for Jetpack Tiled galleries
 *
 * @package SDLJ
 * @copyright Copyright (C) 2018-2023, Saskia Teichmann, WordPress studio
 * @license   http://www.gnu.org/licenses/gpl-2.0.html GNU General Public License, version 2 or higher
 *
 * @wordpress-plugin
 * Plugin Name: Divi Lightbox for Jetpack Tiled galleries
 * Plugin URI: https://lightbox-test.saskialund.de/
 * Description: Adds Divi's native lightbox effect to Jetpack Tiled galleries and images placed via "Add media". Requires an activated Divi theme.
 * Version: 1.1.3
 * Requires at least: 4.6
 * Requires PHP: 7.0
 * Author: Saskia Teichmann
 * Author URI: https://www.saskialund.de/
 * License: GPLv2 or later
 * Text Domain: slitweb-divi-jetpack-lightbox
 * Domain Path: /languages/
 * Contributors: Jyria
 */

// Prevent direct access to the plugin.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Nice try! :)' );
}

if ( ! defined( 'SDLJ_FILE' ) ) {
	define( 'SDLJ_FILE', __FILE__ );
}

add_action( 'wp_footer', 'divi_jetpack_lightbox_js', 30 );
if ( ! function_exists( 'divi_jetpack_lightbox_js' ) ) {
	/**
	 * Output of plugin JS after the footer scripts.
	 */
	function divi_jetpack_lightbox_js() {
		if ( ! class_exists( 'ET_Builder_Module' ) && 'Divi' !== get_template() ) {
			return;
		}
		?>
		<script type="text/javascript">
		(function( $ ) {
			if ( ! $ ) {
				return;
			}
			$( function() {
				if ( ! $.magnificPopup || ! $.magnificPopup.instance || typeof $.fn.magnificPopup !== 'function' ) {
					return;
				}

				// Magnific fokussiert zunächst den Container. An beiden Rändern im Dialog bleiben.
				function cycleFocus( event ) {
					if ( event.key !== 'Tab' || event.altKey || event.ctrlKey || event.metaKey ) {
						return;
					}
					var controls = $( this ).find( 'button:enabled, a[href], [tabindex]' ).filter( ':visible' ).filter( function() {
						return this.tabIndex >= 0;
					} );
					var first = controls[0];
					var last = controls[ controls.length - 1 ];
					if ( ! first ) {
						event.preventDefault();
						this.focus();
					} else if ( event.target === this || event.target === ( event.shiftKey ? first : last ) ) {
						event.preventDefault();
						( event.shiftKey ? last : first ).focus();
					}
				}

				var options = {
					type: 'image',
					removalDelay: 500,
					mainClass: 'mfp-fade',
					autoFocusLast: true,
					callbacks: {
						open: function() {
							this.wrap.on( 'keydown.sdlj', cycleFocus );
							if ( this.st.gallery && this.st.gallery.enabled && this.items.length > 1 ) {
								bindSwipe( this );
							}
						},
						close: function() {
							this.wrap.off( '.sdlj' );
						}
					},
					zoom: {
						enabled: ! ( window.et_pb_custom && window.et_pb_custom.is_builder_plugin_used ),
						duration: 500,
						opener: function( element ) {
							return element.find( 'img' );
						}
					}
				};

				// Einzelbilder separat binden. Galerien und Divis eigene Module behalten ihre Links.
				$( '.entry-content a[href]' ).each( function() {
					var link = $( this );
					if ( ! link.children( 'img' ).length || ! /\.(jpe?g|gif|png)(?:[?#]|$)/i.test( this.href ) ) {
						return;
					}
					if ( link.closest( '.gallery, .gallery-item, .wp-block-gallery, .tiled-gallery, .et_post_gallery, .et_pb_gallery, .et_pb_image, .et_pb_gallery_image, .et_pb_lightbox_image' ).length ) {
						return;
					}
					link.magnificPopup( $.extend( true, {}, options ) );
				} );

				// Einheitlicher Touch-Pfad auch bei geladenem jQuery Mobile.
				function bindSwipe( popup ) {
					var start;
					popup.wrap.on( 'touchstart.sdlj', function( event ) {
						// Keine zweite Erkennung in Divis delegierten Gesten am Body starten.
						event.stopPropagation();
						var touches = event.originalEvent.touches;
						start = touches.length === 1 ? touches[0] : null;
					} ).on( 'touchcancel.sdlj', function() {
						start = null;
					} ).on( 'touchend.sdlj', function( event ) {
						var from = start;
						var to = event.originalEvent.changedTouches[0];
						start = null;
						if ( ! from || ! to || from.identifier !== to.identifier ) {
							return;
						}
						var dx = to.clientX - from.clientX;
						var dy = to.clientY - from.clientY;
						if ( Math.abs( dx ) < 50 || Math.abs( dx ) < 2 * Math.abs( dy ) ) {
							return;
						}
						if ( dx < 0 ) {
							popup.next();
						} else {
							popup.prev();
						}
					} );
				}

				<?php if ( class_exists( 'Jetpack' ) ) : ?>
				$( '.tiled-gallery' ).each( function() {
					var gallery = $( this );
					var selector = '.tiled-gallery-item a[href]';
					var count = gallery.find( selector ).length;
					if ( ! count ) {
						return;
					}
					// et_post_gallery würde Divis abweichenden Klickselektor aktivieren.
					gallery.attr( 'data-per_page', count ).magnificPopup( $.extend( true, {}, options, {
						delegate: selector,
						gallery: { enabled: true, navigateByImgClick: true },
						image: {
							titleSrc: function( item ) {
								return $( '<span>' ).text( item.el.find( 'img' ).attr( 'alt' ) || '' ).html();
							}
						}
					} ) );
				} );
				<?php endif; ?>
			} );
		})( window.jQuery );
		</script>
		<?php
	}
}
