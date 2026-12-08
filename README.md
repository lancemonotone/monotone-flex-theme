<div align="center">
<h1>Monotone Flex Theme</h1>
  <img src="logo.jpg" width="400" alt="Monotone Flex Theme">
</div>

Monotone is a classic WordPress theme that uses Bootstrap 5 and ACF Flexible Content. The front-end, admin, and editor assets are built with Vite and SCSS.

## Why I built the Flex Page builder

Gutenberg blocks were a great idea, but early block editing was brutal. Gutenberg expected us to speak React when we all spoke PHP, and the developer documentation was confusing and inconsistent. I built Flex Page to give editors a modular way to build pages with familiar WordPress tools. Each module had its own ACF fields, PHP template, assets, and a thumbnail preview in the layout picker.

The Block API improved, and I now prefer ACF Blocks. That idea lives on in [RM Blocks](https://github.com/lancemonotone/rm-blocks), the standalone ACF Blocks plugin I use on my portfolio site, [rusmiller.com](https://rusmiller.com/). It registers blocks and their fields, handles assets, and gives each block its own editor template. The blocks can be reused across block-enabled themes.

That said, take a trip back in time with me.

![ACF Flexible Content layout picker showing the four Flex modules and a preview thumbnail for Full Width Section](docs/images/flex-module-picker.webp)

![Flex Page editor showing four module rows with the Spacer module expanded to reveal its height controls](docs/images/flex-page-editor.webp)

## Requirements

- WordPress 6.1 or later and PHP 8.0 or later, as declared in [style.css](style.css).
- Advanced Custom Fields Pro for the Flexible Content field, templates, and theme options.
- Node.js and npm to rebuild assets. The locked build was verified with Node.js 22.16 and npm 10.9.2.

## Installation

1. Place the theme folder in `wp-content/themes/`. Keep the folder structure intact, including the compiled assets under `assets/build/`, `assets/build-admin/`, and `assets/build-editor/`.
2. Install and activate ACF Pro, then activate the theme under **Appearance → Themes**. On theme switch, Monotone also attempts to activate ACF Pro and Autoptimize if they are installed at their standard plugin paths. Autoptimize is optional for rendering.
3. In **ACF → Field Groups**, sync the bundled groups if ACF lists them as available for sync. Assign a menu to **Primary Menu** under **Appearance → Menus**.
4. Create or edit a page, choose **Flex Page Template**, then add and order rows in **Flex Modules**.

## Build assets

Run these commands from the theme directory.

```sh
cd assets
npm ci
npm run build-all
```

| Command             | Output                                              |
| ------------------- | --------------------------------------------------- |
| `npm run build-all` | One-time front-end, admin, and editor builds        |
| `npm run build`     | Front-end build in watch mode under `assets/build/` |
| `npm run admin`     | ACF editor enhancements under `assets/build-admin/` |
| `npm run editor`    | Editor CSS under `assets/build-editor/`             |

PHP loads the front-end and admin bundles directly from the build directories. Each available bundle is enqueued independently.

## ACF Flexible Content

The **Flex Layouts** group in `acf-json/` defines the **Flex Modules** field (`template_flex_page`) for pages using `template-flex-page.php`. Each row stores a layout slug and its subfields. The template calls `ACF_Flex_Page::get_layout()`, which walks the rows in editor order and loads `layouts/{slug}/{slug}.php` for each one.

The bundled layouts are Full Width Section, Divider, Spacer, and Full Width Image. Each module can include a thumbnail for the ACF layout picker and its own JS and SCSS. Layout scripts are imported by `layouts/layouts.js`, which is part of the Vite front-end entry. The admin bundle supplies the layout title and picker enhancements.

## License

Monotone Flex Theme is licensed under [GPL-2.0-or-later](LICENSE).
