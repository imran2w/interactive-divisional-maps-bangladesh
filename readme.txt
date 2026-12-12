=== Interactive Divisional Maps Bangladesh ===
Contributors: imran2w
Donate link: https://imran.link/
Tags: bangladesh, map, interactive map, divisions, svg map
Requires at least: 6.3
Tested up to: 7.2
Stable tag: 3.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An interactive map of Bangladesh with 8 clickable divisions. Add it with a block, widget or shortcode, link each division and pick your colours.

== Description ==

Show a map of Bangladesh where each of the 8 divisions (Barishal, Chattogram, Dhaka, Khulna, Mymensingh, Rajshahi, Rangpur and Sylhet) is a link. It suits news portals, directories, schools, NGOs and any site that sorts its content by region.

The map is drawn as SVG straight into the page: it is sharp at any size, works without JavaScript and loads nothing from other sites.

= Features =

* **Block, widget and shortcode.** Each map can have its own links and options; anything you leave empty follows the settings. The block and shortcode take any colours; the widget offers the colour presets.
* **Links to anything:** a page, post, category, tag or any address. Start typing a title in the settings and pick it from the list. Open links in a new tab if you like.
* **Colours:** six presets (Green, Flag, Blue, Maroon, Light, Dark), your own colours for land, pointed-at and highlighted divisions, rivers, borders, names and pins, and a colour for each division.
* **Highlight a division,** or let the map highlight the division whose link is the page being viewed.
* **Tooltip** with the division name and your own short text.
* **Names in Bangla** (the original lettering) **or English,** or no names. Pins and shadows can be turned off.
* **Live preview** on the settings page.
* **Accessible:** divisions are real links with names for screen readers, they can be reached with the Tab key and show a clear focus outline, and Windows high-contrast mode is supported.
* **Several maps on one page,** each with its own look.

= Shortcode =

`[interactive_divisional_maps_bd]`

Options (all optional):

* `preset` – green, flag, blue, maroon, light or dark.
* `land_color`, `hover_color`, `active_color`, `river_color`, `border_color`, `label_color`, `pin_color` – a colour such as `#1d4f91`.
* `labels` – bn, en or none.
* `pins`, `shadow`, `tooltip`, `new_tab`, `auto_active` – yes or no.
* `active` – a division to highlight: barisal, chittagong, dhaka, khulna, mymensingh, rajshahi, rangpur or sylhet.
* A division name, such as `dhaka="/dhaka/"` – the link for that division.
* A division name with `_color`, such as `sylhet_color="#0f766e"` – that division's colour.
* `max_width` – the largest width in pixels.
* `class` – extra CSS classes.

Example: `[interactive_divisional_maps_bd preset="blue" labels="en" dhaka="/dhaka/" active="dhaka" max_width="400"]`

The old `[interactive_divitional_maps_bd]` spelling still works.

= For developers =

* Filters: `idm_bd_map_args` (the options of one map), `idm_bd_division_link` (a division's link), `idm_bd_map_html` (the finished HTML), `idm_bd_divisions` (division names) and `idm_bd_presets` (colour presets).
* JavaScript events on the map element: `idm:division-hover` and `idm:division-click`. Both carry `detail.division`, `detail.name` and `detail.url`. Call `event.preventDefault()` on `idm:division-click` to stop the link from opening, for example to show your own content instead.
* Every colour is a CSS custom property on `.idm-map` (`--idm-land`, `--idm-hover`, `--idm-active`, `--idm-river`, `--idm-border`, `--idm-label`, `--idm-pin`), so a theme can restyle every map.

= Credits =

* Developer: [ALI IMRAN](https://imran.link/)
* E-mail: imran4dev@gmail.com

== Installation ==

1. In your dashboard go to Plugins > Add New, search for "Interactive Divisional Maps Bangladesh", then install and activate it.
2. Go to Settings > Divisional Maps to set the links and colours.
3. Add the "Bangladesh Map" block, the "Bangladesh Map" widget or the shortcode where you want the map.

== Frequently Asked Questions ==

= How do I link a division to a category? =

In Settings > Divisional Maps, click the division's link box and start typing the category name, then pick it from the list. You can also paste any address.

= Can two maps on one page look different? =

Yes. Give each block or widget its own options, or add options to the shortcode. Options you leave empty follow the settings.

= Does the map work without JavaScript? =

Yes. The divisions are ordinary links. JavaScript only adds the tooltip and the events for developers.

= Does the plugin load anything from other sites? =

No. The map, its styles and its script are all part of the plugin.

= I updated from version 2. Do I need to do anything? =

No. Your links, colours and widgets are carried over. In version 2 every widget used the global settings; after the update each widget keeps its title and follows the settings as before, and you can now change each one on its own. The "#" placeholder links of version 2 become "no link".

== Screenshots ==

1. The map in Bangla, in English with a highlighted division, and in the Dark and Light presets.
2. Settings > Divisional Maps: links, colours for each division, tooltip text and a live preview.
3. The "Bangladesh Map" block in the editor, with the Flag preset and Dhaka highlighted.

== Changelog ==

= 3.0.0 =
* Rebuilt from scratch. The map is now drawn into the page, with no extra download, and works without JavaScript.
* New "Bangladesh Map" block with its own links, colours and options.
* Each widget and shortcode can now have its own links and options (the widget with a colour preset, the shortcode with any colours); version 2 used one set for all.
* Six colour presets, colours for borders, names, pins and the highlighted division, and a colour for each division.
* Highlight a division, or the one whose link is the page being viewed.
* Tooltip with the division name and your own text.
* Names in Bangla or English, or none; pins and shadows can be turned off.
* Link suggestions for your pages, posts, categories and tags, and an option to open links in a new tab.
* Live preview on the settings page, and a Settings link on the Plugins screen.
* Accessibility: names for screen readers, keyboard focus outline, high-contrast mode.
* Several maps on one page no longer clash.
* Fixed: a division's link could not be cleared once saved.
* Fixed: saving a widget changed the settings of every widget.
* The map file is about a third smaller.
* For developers: filters and JavaScript events.
* Requires WordPress 6.3 and PHP 7.4.

= 2.0.0 =
* Added settings page.
* Added options for map colors (division fill, hover fill, and river line color).

= 1.1 =
* New shortcode: [interactive_divisional_maps_bd]

= 1.0 =
* Initial release.

== Upgrade Notice ==

= 3.0.0 =
Major update, rebuilt from scratch: new block, per-widget settings, presets, tooltips and English names. Your links, colours and widgets are carried over. Requires WordPress 6.3 and PHP 7.4.
