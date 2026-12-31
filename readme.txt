=== Lovecraft Blocks ===
Contributors: Anlino
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_donations&business=anders%40andersnoren%2ese&lc=US&item_name=Free%20WordPress%20Themes%20from%20Anders%20Noren&currency_code=USD&bn=PP%2dDonationsBF%3abtn_donateCC_LG%2egif%3aNonHosted
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: trunk
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A blog theme, rebuilt from the classic Lovecraft theme as a block theme.

== Description ==

Lovecraft Blocks is a blog theme, rebuilt from the classic Lovecraft theme as a block theme. You can edit every part of it in the Site Editor. It includes more than 30 patterns for headers, footers, post lists, sidebar and footer widgets, and About, Archives and Contact pages, along with post and page layouts with and without the sidebar that you can make the default. It’s built with accessibility in mind.

== Accessibility ==

Lovecraft Blocks is built with accessibility in mind. This is what the theme does:

* Skip link: A “Skip to content” link is the first focusable element on every page, and takes you past the header and the menu to the main content.
* Keyboard navigation: Menus, submenus, the mobile menu and all forms work with a keyboard. Links, buttons and form fields show a visible focus indicator.
* Headings: The site title is the main heading on the front page and the blog page. On other pages, the post or page title is the main heading, and the headings below it follow in order.
* Landmarks: Every page has header, navigation, main content and footer landmarks. The sidebar is marked as complementary content.
* Color contrast: Text has a contrast ratio of at least 4.5:1 against its background in the default colors. Link underlines and focus indicators have at least 3:1.
* Links: Links in text are underlined, so they don’t rely on color alone.
* Forms: The fields in the comment form have visible labels, and the search fields have labels for screen readers.
* Motion: The transitions on links, buttons and form fields are turned off when your device is set to reduce motion.
* Icons: The theme’s decorative icons are hidden from screen readers.

If you find an accessibility issue in the theme, please report it in the theme’s support forum on WordPress.org: https://wordpress.org/support/theme/lovecraft-blocks/

== Installation ==

1. Make sure you’re running WordPress 7.2 or later.
2. Upload the theme.
3. Activate the theme.

== Frequently Asked Questions ==

= I’m switching from Lovecraft. What happens to my widgets? =
Block themes don’t have widget areas, so your Lovecraft widgets won’t show in Lovecraft Blocks. They aren’t deleted, though. WordPress keeps them, and they come back if you switch back to Lovecraft.

In Lovecraft Blocks, the sidebar and the footer are template parts that you edit with blocks in the Site Editor (Appearance → Editor). Most widgets have a matching block, like Search, Latest Posts, Categories, Archives, Tag Cloud, Paragraph and Custom HTML. The Widgets pattern category also has more than a dozen ready-made sections for the sidebar and footer, from an About box and recent posts to tags, a featured post and a newsletter signup. The “Footer with topics, latest posts and latest comments” pattern has three columns, like Lovecraft’s Footer One, Two and Three.

= Does Lovecraft Blocks support post formats? =
Yes. The Aside, Image, Quote and Status formats have cards of their own, and you can add cards for the other formats. You set a post’s format under Format in the post settings in the editor. The formats change how posts look on the blog and archive pages:

* Aside and Status: the card shows the text without the title and the featured image. They’re meant for short notes.
* Image: the card shows only the image, with its caption, the date and the comments below. The image is the post’s featured image, or the first image in the post if it doesn’t have one.
* Quote: the card shows the post without the title and the featured image, with the date centered below. Use the Pullquote block for a large, centered quote, or the Quote block for a smaller one.

To change how the cards look, edit the template parts that start with Post List Item in the Site Editor. The Site Editor shows the regular card for all posts in the list, but your site shows the right one for each format.

Posts with the other formats look like all other posts. To give a format its own card, create a template part in the Site Editor and name it Post List Item, followed by the name of the format in English, like Post List Item: Link. Your site uses it for all posts with that format.

To list only posts with a certain format, use the format filter of the Query Loop block.

= How do I change the header? =
Open the Site Editor (Appearance → Editor), select the header, choose “Edit original”, and pick a header layout under Design in the sidebar.

= How do I change whether the navigation bar sticks to the top? =
On tablets and computers, the navigation bar stays at the top of the screen while you scroll. On phones it scrolls away with the page, so it doesn’t take up space you need for reading.

To change it, open the Site Editor (Appearance → Editor), select the navigation bar, choose “Edit original”, and select the Group block that holds the menu. To make it scroll away on all screens, set Position to Default in the block settings. To make it stick on phones too, pick Mobile in the device preview menu in the top toolbar, make sure “Responsive styles” is checked, and set Position to Sticky.

= Why don’t I see the sidebar on phones and tablets? =
The sidebar only shows on screens that are wide enough to have it next to the content, from 1024 pixels. On smaller screens, visitors would have to scroll past it to get to the links to more posts. The topics and pages are in the footer.

To show it below the content on phones and tablets too, open the Site Editor (Appearance → Editor), select the sidebar, choose “Edit original”, and select the Sidebar group. Then select the Hidden button in the block toolbar, uncheck “Hide on Tablet” and “Hide on Mobile”, select Apply, and save. This changes it in all templates. If you only want to show one thing there, like a newsletter signup, you can add it to the footer instead.

= How do I add a search field on phones and tablets? =
The search field is in the sidebar, which only shows on wide screens. There are three ways to add one for smaller screens, all in the Site Editor (Appearance → Editor):

* On phones: Use the “Header with centered title” pattern, which has a search button on phones.
* On phones and tablets: Add a Search block to the footer. Select the footer, choose “Edit original”, and add the block where you want it.
* On phones and tablets: Show the sidebar below the content. See the question above.

= How do I stop the sidebar from staying in view when I scroll? =
Open the Site Editor (Appearance → Editor), select the sidebar, choose “Edit original”, select the Sidebar group, and change Position to Default in its settings.

= Can I use the layout without the sidebar by default? =
Yes. In the Site Editor, open the Pages or Single Posts template, and pick a layout under Design in the sidebar. Pages can be set to Pages No Sidebar or Pages Full Width, and posts to Single Posts No Sidebar. To change the layout of a single post or page, pick the Post No Sidebar, Page No Sidebar or Page Full Width template in its settings instead.

= How do I change the colors and fonts? =
Open the Site Editor and go to Styles. You can change the colors and fonts for the whole site, or for one type of block at a time. To get the look of the original Lovecraft theme back, pick “Lovecraft” under both colors and fonts. The font pairing has the original’s fonts, with Gelasio in place of Georgia. Its Lato font doesn’t have all the letters in some languages, like Czech, Hungarian, Romanian and Turkish.

= Where can I get support? =
Post your question in the theme’s support forum on WordPress.org: https://wordpress.org/support/theme/lovecraft-blocks/

= Where can I request a feature or report a bug? =
Open an issue in the Lovecraft Blocks GitHub repository: https://github.com/andersnoren/lovecraft-blocks

== Copyright ==

Lovecraft Blocks WordPress Theme, (C) 2026 Anders Norén.
Lovecraft Blocks is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Licenses ==

Lovecraft Blocks is derived from the Hemingway Blocks WordPress Theme, (C) 2026 Anders Norén.
License: GPLv2 or later, https://www.gnu.org/licenses/gpl-2.0.html
Source: https://github.com/andersnoren/hemingway-blocks

Hemingway Blocks is derived from the Twenty Twenty-Four WordPress Theme, (C) 2023 WordPress.org.
License: GPLv2 or later, https://www.gnu.org/licenses/gpl-2.0.html
Source: https://wordpress.org/themes/twentytwentyfour/

Lovecraft Blocks bundles the following third-party resources:

Brygada 1918 font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Brygada+1918

Gelasio font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Gelasio

Hanken Grotesk font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://github.com/marcologous/hanken-grotesk

Lato font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Lato

Newsreader font (instanced at the 18pt optical size)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Newsreader

Playfair Display font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Playfair+Display

Header image (assets/images/header.webp)
A cropped version of "Vršič 2014 (2).jpg" by Aleš Krivec.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/
Source: https://commons.wikimedia.org/wiki/File:Vr%C5%A1i%C4%8D_2014_(2).jpg

Icons (assets/icons/)
Slash, arrow, comment, image and quotation mark icons, made by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Placeholder images (assets/images/placeholders/)
Black placeholder images with an image icon, made by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Avatar placeholder image (assets/images/placeholders/avatar.png)
A gray placeholder with a head and shoulders figure, made by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

== Changelog ==

Version 1.0.0 (XXXX-XX-XX)
-------------------------
- Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
