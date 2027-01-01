# Newspulse WordPress Theme

Newspulse is a responsive news and magazine WordPress theme inspired by the supplied Pulse News Today homepage reference. It uses a navy and red editorial palette, a breaking-news ticker, a featured lead story, compact side headlines, category navigation and a featured article grid.

## Features

- Responsive desktop, tablet and mobile layouts
- Custom logo, site title and optional tagline
- Primary navigation with nested dropdown menus
- Breaking-news ticker populated from recent posts
- Featured homepage lead story and four supporting headlines
- Politics, Business, Technology and World category shortcuts
- Featured article cards with thumbnails, excerpts, dates and estimated reading time
- Main sidebar, four footer widget areas and a dedicated homepage Posts Grid Section
- 12 magazine widgets: Author Info, Express List, Featured Posts (limited), Grid Posts, Latest Posts, List Posts, Most Read, Posts Carousel, Posts Tab, Slider, Tab Filter and Social Links
- Breadcrumb navigation with an on/off setting
- Separate Header and Body Font Family controls plus base font size
- Below Banner Primary and Secondary widget areas with configurable secondary area position
- Sidebar Options to show or hide the main and secondary sidebar areas
- Seven selectable page loader animations: spinner, double ring, dots, bars, pulse, ripple and Newspulse logo
- Archive / Blog layout choices: two-column, three-column, four-column grid or list view
- Numbered archive pagination or AJAX Load More / infinite-style pagination
- Layout controls for content width and left/right sidebar placement
- Live WordPress Customizer preview for supported theme settings
- Most Read widget powered by article view counts
- Responsive widget grids, post lists, carousels and tab panels
- Customizer controls for tagline visibility, ticker visibility, subscribe URL, footer copyright and homepage hero text
- WordPress featured images, custom image sizes, menus and translation-ready strings
- Accessible mobile navigation with keyboard escape support

## Installation

1. Open the repository on GitHub and choose **Code → Download ZIP**.
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
3. Upload the downloaded ZIP and activate **Newspulse**.
4. Open **Appearance → Customize** to configure Newspulse Theme Options, Layout Options, Typography Options, Sidebar Options, Archive / Blog Pages Options and Page Loader. Changes can be previewed in the live Customizer.
5. Add your logo under **Appearance → Customize → Site Identity**.
6. Create a menu under **Appearance → Menus** and assign it to **Primary Navigation**.
7. Add featured images to posts. The homepage automatically uses the newest posts for its lead, side stories and featured article cards.

## Recommended setup

Create categories named **Politics**, **Business**, **Technology** and **World**. Publish at least five posts with featured images for the homepage to resemble the reference design. Create pages such as About Us, Contact Us, Disclaimer, Privacy Policy and Terms and Conditions, then add widgets under **Appearance → Widgets**. Use the **Posts Grid Section** area for homepage magazine blocks and the four Footer Columns for footer content.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer

## Theme details

- Theme name: Newspulse
- Theme slug: `newspulse`
- Text domain: `newspulse`
- Main stylesheet: `style.css`


## Visitor story submissions

Newspulse automatically creates a public **Submit a Story** page at `/submit-story/`. Visitors can submit a headline, their name, email address and story text without creating an account.

- Submissions are always saved as **Pending** WordPress posts. They are never published automatically.
- Administrators receive an email notification when a story is submitted.
- Review submissions in **Dashboard → Posts → All Posts → Pending**. Edit the story if needed, then publish it when approved.
- The submitter's name and email are saved in the post's custom fields / post meta.
- The form includes nonce validation and a basic honeypot spam check.

If you delete the page, Newspulse will recreate it on a later page load. You can also place the shortcode `[newspulse_submit_story]` on another page.
