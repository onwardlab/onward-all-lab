# Onward Lab

A WordPress plugin with conditional settings and CDN loading.

## Description

Onward Lab is a WordPress plugin that provides conditional settings and CDN loading capabilities. It allows you to conditionally load jQuery or Lenis from CDN and attach event handlers to elements on your site.

### Features

- Master switch to enable/disable all functionality
- Mode selection between jQuery and Lenis
- Configurable selectors, events, and messages for each mode
- CDN loading for jQuery and Lenis libraries
- Clean, standards-compliant code

## Installation

1. Download the plugin from GitHub
2. Upload the `onward-lab` folder to the `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress
4. Go to the 'Lab' menu in your admin dashboard
5. Configure the settings as needed

## Configuration

### Master Switch

The master switch enables or disables all plugin functionality. When disabled, no scripts will be loaded on the frontend.

### Mode Selection

Choose between:
- **None**: No scripts will be loaded
- **jQuery**: Loads jQuery from CDN and the plugin's jQuery script
- **Lenis**: Loads Lenis from CDN and the plugin's Lenis script

### jQuery Settings

When jQuery mode is selected, you can configure:
- **Selector**: CSS selector for elements to attach the event to (e.g., `.my-button`, `#my-element`)
- **Event**: Event name to listen for (e.g., `click`, `mouseover`, `keyup`)
- **Message**: Message to display when the event is triggered

### Lenis Settings

When Lenis mode is selected, you can configure:
- **Selector**: CSS selector for elements to attach the event to (e.g., `.my-button`, `#my-element`)
- **Event**: Event name to listen for (e.g., `click`, `mouseover`, `keyup`)
- **Message**: Message to display when the event is triggered

## Development

### Requirements

- PHP 8.0 or higher
- WordPress 6.0 or higher

### Setup for Development

1. Clone the repository
2. Run `composer install` to install PHP dependencies
3. Make your changes
4. Run `composer phpcs` to check for coding standards issues

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

