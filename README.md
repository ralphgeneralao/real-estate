# Produce Estate WordPress Theme

A custom dark real-estate WordPress theme based on the supplied Figma design direction.

## Theme Features

- Custom WordPress theme
- Responsive desktop, tablet, and mobile layouts
- Custom Post Types:
  - Properties
  - Services
  - Team Members
  - Testimonials
- ACF-ready editable fields
- Reusable header, footer, cards, and templates
- Accessible navigation and skip link
- SEO-friendly title support and image alt handling
- Performance-conscious CSS and vanilla JavaScript

## Recommended Plugins

1. Advanced Custom Fields
2. Contact Form 7 or WPForms
3. Yoast SEO or Rank Math
4. ShortPixel, Imagify, or Smush for image optimization

## Installation

1. Copy the `produce-estate` folder into:

   `wp-content/themes/`

2. In WordPress admin, go to:

   `Appearance > Themes`

3. Activate:

   `Produce Estate`

4. Go to:

   `Settings > Permalinks`

5. Click:

   `Save Changes`

This flushes rewrite rules for the `property` custom post type.

## Setup

Create the following pages:

- Home
- About
- Properties
- Blog
- Contact

Then go to:

`Settings > Reading`

Set `Home` as the static front page.

## Menus

Go to:

`Appearance > Menus`

Create a menu and assign it to:

- Primary Menu
- Footer Menu

## ACF

If Advanced Custom Fields is active, the theme automatically registers editable fields for:

- Home hero section
- Home CTA
- Property details
- Team member details

## Assets

Replace placeholder images inside:

`assets/img/`

Recommended image sizes:

- Hero: 1400px wide or larger
- Property cards: 720px by 520px
- Agent/team images: square, minimum 600px by 600px

## Development Notes

The theme avoids heavy JavaScript and uses vanilla JS for the mobile menu and header scroll state.

The CSS is located in:

`assets/css/main.css`

The main JavaScript file is located in:

`assets/js/main.js`