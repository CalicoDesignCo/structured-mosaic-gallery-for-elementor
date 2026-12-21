=== Structured Mosaic Gallery for Elementor ===
Stable tag: 1.7.0
Requires at least: 5.8
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Create responsive image galleries in Elementor with mosaic spans or per-image aspect ratios.

== Installation and updates ==
Install and activate Elementor, then upload the release ZIP through Plugins > Add New > Upload Plugin. Activate the plugin and add the Structured Mosaic Gallery widget in Elementor.

If you have v1.5.1 or earlier, upload this first updater-enabled ZIP once and choose to replace the installed version. Future stable GitHub releases will appear under Dashboard > Updates. Keep the installed plugin folder name when updating. If you need to roll back, use a backup or a previously saved release ZIP.

== Layout ==
Use Custom Pattern for column-by-row mosaic spans. Use Aspect Ratio to repeat a sequence of width-by-height ratios in rows. Choose Masonry to use the same pattern with each new tile placed in the shortest column. Masonry preserves the ratios, so columns can end at different heights. Choose responsive column counts using the device selector.

Media Library images use responsive image candidates when WordPress has suitable image sizes available.

== Changelog ==

= 1.7.0 =
- Added Masonry with exact tile ratios and space reserved for the tallest column.
- Added responsive Media Library image markup and WordPress loading optimization.

= 1.6.0 =
- Added WordPress updates from public stable GitHub releases.
- Includes the wrapped Elementor container height fix from v1.5.1.

= 1.5.1 =
- Fixed Aspect Ratio galleries overlapping following content in wrapped Elementor flex containers.

Previous v1.5.0 changes:
- Added the Aspect Ratio layout. Each image uses one responsive grid column.
- Enter a repeating width-by-height pattern in image order, such as 4x4, 4x5, 5x4, 4x3.
- Custom Pattern remains available for mosaic grid spans.

Previous v1.4.0 changes:
- Added 4x3, 3x4, 4x5, and 5x4 ratios for Custom Pattern and Random Structured layouts.
- Added a supported-ratios note below the Custom Pattern field.
- Added responsive simplification rules for the new large ratios.
- Changed the plugin author to Calico Design.

Previous v1.3.1 changes:
- Fixed light-colored wedges showing inside rounded image-border corners.
- Border radius is now applied to the gallery item only; its overflow clipping cleanly shapes the image and border together.

Previous v1.3.0 changes:
- Added global image border styling in the Images style panel.
- Choose no border, a solid-color border, or a two-color gradient border.
- Added responsive border-width controls.
- Added gradient start color, end color, and angle controls.
- Existing galleries remain borderless by default.

Previous v1.2.0 changes:
- Improved Stretch to Fill logic detects real empty cells in the final grid row.
- Empty bottom cells are filled by extending the image directly above downward.
- Remaining final-row items can stretch horizontally without widening tall items into occupied rows.
- Base Row Height supports px, vw, vh, and percent units.
- Added Gallery Minimum Height control.
- Added Fill Viewport Height option using 100vh/100svh.
