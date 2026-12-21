# Structured Mosaic Gallery for Elementor

Build image galleries with responsive columns, geometric mosaic layouts, and custom image shapes. The widget supports captions, lightbox links, hover effects, and solid or gradient borders.

## Install

1. Install and activate Elementor. The gallery plugin requires WordPress 5.8 or later and PHP 7.4 or later. Use a version of Elementor compatible with your site.
2. [Download the installable ZIP](https://github.com/CalicoDesignCo/structured-mosaic-gallery-for-elementor/releases/latest/download/structured-mosaic-gallery-for-elementor.zip).
3. Upload the ZIP under **Plugins → Add New → Upload Plugin**, then activate it and add **Structured Mosaic Gallery** in Elementor.

## Gallery layouts

- **Custom Pattern** assigns each image a mosaic span measured in grid columns and rows.
- **Aspect Ratio** assigns one image to each column and repeats width-by-height shapes in order. For example, set four desktop columns and enter `4x4, 4x5, 5x4, 4x3`. Each row follows its tallest image. Use one mobile column to stack images without uneven row gaps.
- **Masonry** uses the same ratio pattern and places each new tile in the shortest column. The column bottoms may differ so every tile can keep its assigned shape.

WordPress supplies responsive image candidates for Media Library photos when suitable sizes are available.

## Updates

Upload v1.6.0 once over any earlier installation to enable the GitHub update channel. Later stable releases will appear under **Dashboard → Updates**. WordPress controls whether updates are installed automatically. For rollback, use a site backup or your saved earlier release ZIP.

See [release notes](https://github.com/CalicoDesignCo/structured-mosaic-gallery-for-elementor/releases) for the changelog. Licensed under GPL-2.0-or-later.
