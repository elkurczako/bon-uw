# BON UW Theme

Fully accessible and lightweight, fast theme built for university sites. Supports custom colors and layouts. Supports system color settings (light, dark). Meets WCAG success criteria at top levels. Built with respect to WordPress.org coding standards. Developed and maintained by the University of Warsaw, Office for Persons with Disabilities.

## Description

BON UW theme is a WordPress theme designed specifically for university websites with a focus on accessibility and performance. It provides a range of features to create a modern, accessible website that meets WCAG success criteria at top levels.

### Features

- Fully accessible design meeting WCAG standards
- Support for custom colors and layouts
- Light and dark mode support (respects system color settings)
- Custom post types for university-specific content
- Responsive design for all devices
- Built-in accessible sliders and tabbed sections
- Accessibility tools built-in
- Additional logo area in site header
- Additional widget areas in site header and footer
- Support for multiple languages with Polylang or WPML
- Custom blocks for person cards and other university-specific content
- Smart boxes and panels for flexible content presentation
- Mourning mode in customizer
- Custom 404 page content and image
- Schema.org markup for posts and pages
- Open Graph support

### Homepage layout

- Custom Homepage layout with sections of: Content, News, Smart Panel, Smart Boxes, and Promo
- Sections order can be easily rearranged in a customizer
- Each Homepage section can be enabled /disabled
- Each Homepage section can have a custom width (full width, content width, narrow)
- Two narrow sections are automatically placed inline
- Each Homepage section can have a custom background

### General features

- You can assign multiple Persons custom post type for any post, page, or archive to display persons widget in sidebar for this page.
- You can assign Project custom post type for any post, page, or archive to display project information below content (thin can be, for example, UE project description and required logotypes) .
- You can set custom canonical URLs for posts and pages
- You can create your own excerpts for both posts and pages

### Archives / Category features

- Archives can be displayed as a list or a grid of posts with title, excerpt, and featured image
- A category with only one post redirects the user to this post to simplify navigation
- Category descriptions are enabled and displayed below archive layout controls and posts list

### Posts / Events features

- You can set any post as an Event.
- Events are published between defined dates and set as a draft or trashed on expire
- You can set the expiration date only, and the post will be published automatically
- You can set a number of days to publish Event before expiration date in Writing WordPress options
- You can reuse an Event if it's set as a draft after the expiration date

### Pages features

- You can add "no-cache" headers for selected pages 
- Pages can display a grid / list of child pages below the content with the same layout and controls as archives

### Widgets

- Sibling Pages widget to display links for pages / categories in the same tree branch
- Team Member widget to display Person cards assigned to post, page, or archive

## Installation

1. Upload the `bon-uw` folder to the `/wp-content/themes/` directory
2. Activate the theme through the 'Themes' menu in WordPress
3. Configure theme settings through the WordPress Customizer

## Requirements

- WordPress 5.4 or higher
- PHP 7.4 or higher

## Usage

### Customizer Settings

The theme provides extensive customization options through the WordPress Customizer:

- Colors: Customize main, accent, and text colors
- Layout: Adjust layout settings for different page types
- Components: Enable/disable various theme components
- Accessibility: Configure accessibility features
- Schema.org settings
- Custom Head and body scripts

### Custom Post Types

The theme includes several custom post types:

- Person: For staff/faculty profiles
- Projects: For projects / sponsors logos and descriptions
- Promo Sections: For additional content on Homepage
- Smart Boxes: For simple but useful links with icons
- Smart Panels: For advanced content layouts. Panels can be displayed either as tabbed interface or as accessible sliders

### Shortcodes

The theme provides several shortcodes for displaying dynamic content:

- Latest Posts: `[bon_latest_posts]`
- Smart Boxes: `[bon_smart_boxes]`
- Smart Panels: `[bon_smart_panels]`

## Changelog

### 1.4.4
- Fix for screenreaders when navigating submenus of the main menu with arrows. Previously opened elements were still accessible on closed submenus.

### 1.4.3
- Fixed person inserter block compatibility with Gutenberg
- Fixed blocks translation
- Compatibility with WordPress 7.1.3

### 1.4.2
- Fixed minor CSS issues 

### 1.4.1
- Fixed issue with submenu items not being accessible when zoomed in browsers or with accessibility tools

### 1.4.0
- Rebuilt theme main menu – now fully accessible, supports submenus, changed visual experience
- Fixed menu behavior when using screen readers
- New. Added easy accessible submenu creation
- New. Added automatic submenu item created when parent has real url
- New. Added support for custom label for automatically created submenu item

### 1.3.11
- Minor fixes and improvements

### 1.3.10
- WordPress compatibility update

### 1.3.9
- WordPress compatibility update

### 1.3.8
- Some fixes

### 1.3.7
- Created README files

### 1.3.6 
- Added mourning mode in customizer
- Fixed admin menu help when creating new menu
- Fixed added body classes when polylang enabled

### 1.3.5
- Added person widget preview in Customizer
- Added Open Graph support
- Fixed People/team Members widget in sidebar added as proper classic widget
- Updated translations

### 1.3.4
- Changed archive view - when there's only one post in the category, redirecting to this post

### 1.3.3
- Added new block icons for info and number style variants
- Changed sidebar added to 404 page
- Fixed translation in accessibility tools
- Fixed person image in archives
- Tweaked redirecting authors to 404
- Fixed sidebar persons only on page, post, and category
- Improved widget title link (sibling pages) style

### 1.3.2
- Added person post type to search results
- Fixed minor table styles
- Added displaying current category and its children or top level categories in "Sibling pages" widget

### 1.3.1
- Added new variants for core blocks
- Fixed shortcodes
- Fixed clean install
- Fixed frontend - latest posts didn't show all selected categories
- Numerous style fixes, dark schemes, icons for external links
- Fixed logo change for system dark color scheme
- Added user config for Simple History plugin
- Changed display archive description if description exists and no posts

### 1.3.0
- Reworked smart panels and boxes and archives to shortcode functionality
- Reworked menus
- Added new person post type and person card block
- Major CSS changes
- Added slider functionality for smart panels

### 1.2.0
- Improved accessibility - font size adjusting and responsiveness
- Improved smart-panels admin

### 1.1.0
- Added step arrows for set1, step2 etc CSS classes

### 1.0.0
- First production version

### 0.1.0
- Initial release

## License

GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

## Credits

BON UW theme is based on Underscores https://underscores.me/, (C) 2012-2020 Automattic, Inc.
Underscores is distributed under the terms of the GNU GPL v2 or later.

Normalizing styles have been helped along thanks to the fine work of
Nicolas Gallagher and Jonathan Neal https://necolas.github.io/normalize.css/