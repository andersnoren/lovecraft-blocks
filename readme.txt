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

Lovecraft Blocks is a blog theme with a sidebar and a large header image, rebuilt from the classic Lovecraft theme as a block theme. You can edit every part of it in the Site Editor. It includes more than 30 patterns for headers, footers, sidebar and footer widgets, and About, Archives and Contact pages. Posts and pages have layouts with and without the sidebar, and asides, images, quotes and status updates have their own look on the blog. There are six color schemes, two of them dark, and five font pairings to choose from. It’s built with accessibility in mind.

== Accessibility ==

Lovecraft Blocks is built with accessibility in mind. This is what the theme does:

* Skip link: A “Skip to content” link is the first focusable element on every page, and takes you past the header and the menu to the main content.
* Keyboard navigation: Menus, submenus, the mobile menu and all forms work with a keyboard, and Escape closes submenus and the mobile menu. Links, buttons and form fields show a visible focus indicator.
* Headings: The site title is the main heading on the blog, the page that lists your posts. On other pages, a static front page included, the title of the post, page or archive is the main heading, and the headings below it follow in order. The Page No Title template has no title, so add a main heading yourself when you use it.
* Landmarks: Every page has header, navigation, main content and footer landmarks. The sidebar and the “Keep reading” section are marked as complementary content.
* Color contrast: Text has a contrast ratio of at least 4.5:1 against its background, in the default colors and in all color schemes. Link underlines and focus indicators have at least 3:1.
* Links: Links in text are underlined, so they don’t rely on color alone.
* Forms: The fields in the comment form have visible labels, and the search fields have labels for screen readers.
* Motion: The transitions on links, buttons and form fields, the zoom on images and the movement of arrows are turned off when your device is set to reduce motion.
* Icons: The theme’s decorative icons are hidden from screen readers.

If you find an accessibility issue in the theme, please report it in the theme’s support forum on WordPress.org: https://wordpress.org/support/theme/lovecraft-blocks/

== Installation ==

1. Make sure you’re running WordPress 7.2 or later.
2. Upload the theme.
3. Activate the theme.

== Frequently Asked Questions ==

= I’m switching from Lovecraft. What happens to my widgets, menu and header image? =
Block themes don’t have widget areas, so your Lovecraft widgets won’t show in Lovecraft Blocks. They aren’t deleted, though. WordPress keeps them, and they come back if you switch back to Lovecraft.

In Lovecraft Blocks, the sidebar and the footer are template parts that you edit with blocks in the Site Editor (Appearance → Editor). Most widgets have a matching block, like Search, Latest Posts, Categories, Archives, Tag Cloud, Paragraph and Custom HTML. The Widgets pattern category also has more than a dozen ready-made sections for the sidebar and footer, from an About box and recent posts to tags, a featured post and a newsletter signup. The “Footer with topics, latest posts and latest comments” pattern has three columns, like Lovecraft’s Footer One, Two and Three.

Your menu comes along. If you have more than one, WordPress picks the newest, which may not be the one you want. To change it, select the menu in the Site Editor, choose “Edit original”, and select the menu again. Then open the options menu next to its name in the sidebar, and pick another one under “Import Classic Menus”.

WordPress saves the header image for each theme, so you need to add yours again. See “How do I change the header image?” below. Your logo is saved, and shows when you add a Site Logo block. See “How do I use a logo?”.

= Does Lovecraft Blocks support post formats? =
Yes. The Aside, Image, Quote and Status formats have cards of their own, and you can add cards for the other formats. You set a post’s format under Format in the post settings in the editor. The formats change how posts look on the blog and archive pages:

* Aside and Status: the card shows the text without the title and the featured image. They’re meant for short notes.
* Image: the card shows only the image, with its caption, the date and the comments below. The image is the post’s featured image, or the first image in the post if it doesn’t have one.
* Quote: the card shows the post without the title and the featured image, with the date centered below. Use the Pullquote block for a large, centered quote, or the Quote block for a smaller one.

To change how the cards look, open the Site Editor, go to Patterns → All template parts, and edit the ones that start with Post List Item. The Site Editor shows the regular card for all posts in the list, but your site shows the right one for each format.

Posts with the other formats look like all other posts. To give a format its own card, create a template part in the Site Editor and name it Post List Item, followed by the name of the format in English, like Post List Item: Link. Your site uses it for all posts with that format.

To list only posts with a certain format, use the format filter of the Query Loop block.

= How do I change the header? =
Open the Site Editor (Appearance → Editor), select the header, choose “Edit original”, and pick a header layout under Design in the sidebar. There are two:

* Simple header: the site title to the left and the menu to the right. This is the default.
* Header with centered title: the site title and tagline in the center, with the menu below, like in the original Lovecraft theme. On phones, it also has a search button.

= How do I use a logo? =
Open the Site Editor (Appearance → Editor), select the header, and choose “Edit original”. Replace the Site Title block with a Site Logo block. To show both, group the site title in a Row block, and add the logo there. You can change the size of the logo in the block’s settings.

“Header with centered title” has a second site title, which only shows on phones, in the same row as the menu. To show the logo there too, replace that one as well. Then select Hide in the options menu of the new logo, and check “Hide on Desktop” and “Hide on Tablet”.

The site title is also the main heading on the blog. If you remove it from the header, add a Heading block with the level H1 at the top of the Main group in the Index template, so the page still has one. To hide the heading for everyone but screen reader users, enter screen-reader-text under Advanced → Additional CSS class(es).

= How do I change whether the header sticks to the top? =
On tablets and computers, the bar with the menu stays at the top of the screen while you scroll. On phones it scrolls away with the page, so it doesn’t take up space you need for reading.

To change it, open the Site Editor (Appearance → Editor), select the header, choose “Edit original”, and select the outer Group block that holds the menu. In List View, it’s called Simple header, or Header bar if you use “Header with centered title”. To make it scroll away on all screens, set Position to Default in the block settings. To make it stick on phones too, pick Mobile in the View menu in the top toolbar, make sure “Responsive styles” is checked in the same menu, and set Position to Sticky.

= How do I change the header image? =
Open the Site Editor (Appearance → Editor), select the header image, choose “Edit original”, select the image, and replace it. This changes it everywhere it’s shown.

Posts and pages show their featured image there instead, or the header image if they don’t have one. To always show the header image, open the Single Posts template in the Site Editor, select the image at the top, choose “Edit original”, and pick the header image under Design in the sidebar. This changes both posts and pages.

To have no image at the top of posts or pages, pick the No Image layout. See “Can I use another layout for posts and pages?”.

The header image is up to 520 pixels high, and featured images up to 640. To change the height, select the image after choosing “Edit original”, and go to Advanced → Additional CSS in its settings. For an image that’s 300 pixels high, replace the CSS there with this: & img { max-height: 300px; }. If you want it to be taller, you may also need to pick another aspect ratio under Styles.

= How do I remove the author, date or categories? =
Open the Site Editor (Appearance → Editor).

* Author and date: go to Patterns → All template parts → Post Meta, which has the line with the author and date. Delete the paragraph to remove both. To keep only the date, replace it with a Date block, and give the block a top margin. This changes the blog, the archives and single posts.
* Categories on the blog and archives: go to Patterns → All template parts → Post List Item, and delete the Categories block.
* Categories in single posts: go to Templates → Single Posts, select the post content, choose “Edit pattern”, and delete the Categories block.

= Can I show excerpts instead of full posts on the blog? =
Yes. Open the Site Editor (Appearance → Editor), go to Patterns → All template parts → Post List Item, and replace the Content block with an Excerpt block. This changes the blog and the archives.

To shorten only some posts, add a More block where you want the preview to end when you edit the post. The blog then shows the text above it, with a “Continue reading” link.

= Can I use another layout for posts and pages? =
Yes. To change all posts or all pages, open the Single Posts or Pages template in the Site Editor, and pick a layout under Design in the sidebar. To change a single post or page, pick a template in its settings instead. These are the layouts:

* No Sidebar: the content is centered, without the sidebar.
* Image in Content: the header image is at the top, and the featured image is in the post or page.
* No Image: there’s no image at the top. You can only pick this one in the Site Editor, for all posts or all pages.
* Full Width: there’s no sidebar, and the content can be wider. This one is only for pages.
* Page No Title: an empty page without a title, for building your own page with patterns. You can only pick this one in the page’s settings.

= Why don’t I see the sidebar on phones and tablets? =
The sidebar only shows on screens that are wide enough to have it next to the content, from 1024 pixels. On smaller screens, visitors would have to scroll past it to get to the links to more posts. The topics and pages are in the footer.

To show it below the content on phones and tablets too, open the Site Editor (Appearance → Editor), select the sidebar, choose “Edit original”, and select the Sidebar group. Then select the Hidden button in the block toolbar, uncheck “Hide on Tablet” and “Hide on Mobile”, select Apply, and save. This changes it in all templates. If you only want to show one thing there, like a newsletter signup, you can add it to the footer instead.

= Can I remove the sidebar from the blog? =
Yes. Open the Site Editor (Appearance → Editor), go to Templates → Index, and delete the column that holds the sidebar. It’s easiest to find in List View. The posts then get the full width, and the text stays centered. Do the same in the All Archives and Search Results templates.

For posts and pages, pick the No Sidebar layout instead. See “Can I use another layout for posts and pages?”.

= How do I stop the sidebar from staying in view when I scroll? =
Open the Site Editor (Appearance → Editor), select the sidebar, choose “Edit original”, select the Sidebar group, and change Position to Default in its settings.

= How do I add a search field on phones and tablets? =
The search field is in the sidebar, which only shows on wide screens. There are three ways to add one for smaller screens, all in the Site Editor (Appearance → Editor):

* On phones: Use the “Header with centered title” pattern, which has a search button on phones.
* On phones and tablets: Add a Search block to the footer. Select the footer, choose “Edit original”, and add the block where you want it.
* On phones and tablets: Show the sidebar below the content. See “Why don’t I see the sidebar on phones and tablets?”.

= How do I change the colors and fonts? =
Open the Site Editor and go to Styles. You can change the colors and fonts for the whole site, or for one type of block at a time. There are six color schemes and five font pairings to pick from, named after H. P. Lovecraft and his stories. “The Colour Out of Space” and “The Haunter of the Dark” are dark color schemes.

The default fonts are Brygada 1918 for titles, Newsreader for text, and Hanken Grotesk for menus and details. To get the look of the original Lovecraft theme back, pick “Lovecraft” under both colors and fonts. The font pairing has the original’s fonts, with Gelasio in place of Georgia. Its Lato font doesn’t have all the letters in some languages, like Czech, Hungarian, Romanian and Turkish.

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

EB Garamond font (without the characters and features the theme doesn’t need)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/EB+Garamond

Fraunces font (without the “Soft” and “Wonky” axes)
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Fraunces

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

Zilla Slab font
License: SIL Open Font License, 1.1, https://opensource.org/licenses/OFL-1.1
Source: https://fonts.google.com/specimen/Zilla+Slab

Header image (assets/images/header.webp)
A cropped version of "Vršič 2014 (2).jpg" by Aleš Krivec.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/
Source: https://commons.wikimedia.org/wiki/File:Vr%C5%A1i%C4%8D_2014_(2).jpg

Icons (assets/icons/)
Slash, arrow, comment, image and quotation mark icons, made by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Placeholder images (assets/images/placeholders/)
Placeholder images with an image icon, made by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

Avatar placeholder image (assets/images/placeholders/avatar.png)
A gray placeholder with a head and shoulders figure, made by Anders Norén.
License: CC0 Public Domain, https://creativecommons.org/publicdomain/zero/1.0/

=== Images in screenshot.jpg ===

Header image: the default header image, credited above.

The images below are from the WordPress.org Photo Directory, and show as small, cropped images in the sidebar.
License: CC0 https://creativecommons.org/publicdomain/zero/1.0/

“An old typewriter” by Ivan Tsoma
https://wordpress.org/photos/photo/526651a304/

A stack of four books on a wooden desk, by Faisal Ahammad
https://wordpress.org/photos/photo/667aedd41a/

“Train seats” by Paal Joachim Romdahl
https://wordpress.org/photos/photo/47063503d6/

A narrow, wet street between white buildings, by Imoto Hiroki
https://wordpress.org/photos/photo/66669d0b36/

== Changelog ==

Version 1.0.0 (XXXX-XX-XX)
-------------------------
- Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
