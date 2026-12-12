![Interactive Divisional Maps Bangladesh](.wordpress-org/banner-772x250.png)

# Interactive Divisional Maps Bangladesh

[![WordPress Plugin Version](https://img.shields.io/wordpress/plugin/v/interactive-divisional-maps-bangladesh)](https://wordpress.org/plugins/interactive-divisional-maps-bangladesh/)
[![Requires WordPress](https://img.shields.io/badge/WordPress-6.3%2B-21759b)](https://wordpress.org/download/)
[![Requires PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](https://www.gnu.org/licenses/gpl-2.0.html)

An interactive map of Bangladesh with 8 clickable divisions. Add it with a block, widget or shortcode, link each division and pick your colours.

**Plugin page:** https://wordpress.org/plugins/interactive-divisional-maps-bangladesh/

## Screenshots

| Map styles | Settings page | Block editor |
| --- | --- | --- |
| ![The map in Bangla, English, Dark and Light presets](.wordpress-org/screenshot-1.png) | ![Settings > Divisional Maps with live preview](.wordpress-org/screenshot-2.png) | ![The Bangladesh Map block in the editor](.wordpress-org/screenshot-3.png) |

## Features

- **Block, widget and shortcode.** Each map can have its own links and options; anything left empty follows the global settings. The block and shortcode take any colours, the widget offers the presets.
- **Links to anything:** a page, post, category, tag or any address, with title suggestions as you type. Optionally open links in a new tab.
- **Colours:** six presets (Green, Flag, Blue, Maroon, Light, Dark), custom colours for land, hover, highlight, rivers, borders, names and pins, plus a colour for each division.
- **Highlight** a division, or let the map highlight the division whose link is the current page.
- **Tooltip** with the division name and your own short text.
- **Names in Bangla** (the original lettering) **or English**, or none. Pins and shadows can be turned off.
- **Inline SVG:** sharp at any size, works without JavaScript, loads nothing from other sites.
- **Accessible:** real links with screen-reader names, keyboard focus outline, Windows high-contrast support.
- **Several maps on one page**, each with its own look.

## Installation

1. In WordPress go to **Plugins > Add New**, search for "Interactive Divisional Maps Bangladesh", install and activate.
   Or clone this repository into `wp-content/plugins/interactive-divisional-maps-bangladesh`.
2. Go to **Settings > Divisional Maps** to set links and colours.
3. Add the **Bangladesh Map** block, the **Bangladesh Map** widget or the shortcode.

## Shortcode

```
[interactive_divisional_maps_bd preset="blue" labels="en" dhaka="/dhaka/" active="dhaka" max_width="400"]
```

All options are optional:

| Option | Values |
| --- | --- |
| `preset` | `green`, `flag`, `blue`, `maroon`, `light`, `dark` |
| `land_color`, `hover_color`, `active_color`, `river_color`, `border_color`, `label_color`, `pin_color` | A colour, e.g. `#1d4f91` |
| `labels` | `bn`, `en`, `none` |
| `pins`, `shadow`, `tooltip`, `new_tab`, `auto_active` | `yes`, `no` |
| `active` | A division key to highlight |
| `<division>` | Link for that division, e.g. `dhaka="/dhaka/"` |
| `<division>_color` | Colour for that division, e.g. `sylhet_color="#0f766e"` |
| `max_width` | Largest width in pixels |
| `class` | Extra CSS classes |

Division keys: `barisal`, `chittagong`, `dhaka`, `khulna`, `mymensingh`, `rajshahi`, `rangpur`, `sylhet`.

The old `[interactive_divitional_maps_bd]` spelling still works.

## For developers

### PHP filters

| Filter | Arguments | Purpose |
| --- | --- | --- |
| `idm_bd_map_args` | `$args`, `$input` | Options of one map |
| `idm_bd_division_link` | `$link`, `$division`, `$args` | A division's link (`''` for none) |
| `idm_bd_map_html` | `$html`, `$args` | The finished map HTML |
| `idm_bd_divisions` | `$divisions` | Division names (`key => [ 'en' => …, 'bn' => … ]`) |
| `idm_bd_presets` | `$presets` | Colour presets |

```php
// Send every division to its category archive.
add_filter( 'idm_bd_division_link', function ( $link, $division ) {
	return $link ?: home_url( '/category/' . $division . '/' );
}, 10, 2 );
```

### JavaScript events

Dispatched on the `.idm-map` element and bubbling: `idm:division-hover` and `idm:division-click`. `event.detail` has `division`, `name` and `url`. `idm:division-click` is cancelable: call `preventDefault()` to stop the link from opening.

```js
document.addEventListener( 'idm:division-click', function ( event ) {
	event.preventDefault();
	console.log( event.detail.division, event.detail.url );
} );
```

### CSS custom properties

Every colour is a custom property on `.idm-map`, so a theme can restyle all maps:

```css
.idm-map {
	--idm-land: #1d4f91;
	--idm-hover: #2f6fc4;
	--idm-active: #f4b400;
	--idm-river: #9cc3ff;
	--idm-border: #ffffff;
	--idm-label: #ffffff;
	--idm-pin: #e11d48;
}
```

## Project structure

```
plugin-main.php            Plugin bootstrap
uninstall.php              Removes saved options on uninstall
includes/
  class-idm-map.php        Map rendering, shortcode, block and widget registration, filters
  class-idm-widget.php     "Bangladesh Map" widget
  map-data.php             SVG path data for the divisions
  admin.php                Settings > Divisional Maps page
blocks/map/block.json      "Bangladesh Map" block definition
assets/css/                Front-end and admin styles
assets/js/                 Front-end script, block editor script, admin script
.wordpress-org/            Banner, icons and screenshots for WordPress.org
```

## Releases

The full changelog is in [readme.txt](readme.txt).

## Credits

- Developer: [ALI IMRAN](https://imran.link/)
- E-mail: imran4dev@gmail.com

## License

GPL-2.0-or-later. See https://www.gnu.org/licenses/gpl-2.0.html
