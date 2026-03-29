=== Content Scheduler ===
Contributors: joaoluisprado
Tags: schedule, content, visibility, timer, elementor
Requires at least: 5.9
Tested up to: 6.5
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Schedule any content to appear and disappear automatically. Works with Gutenberg, Elementor, widgets, carousels and any HTML.

== Description ==

**Content Scheduler** lets you control exactly when any piece of content on your site is visible — without touching any code.

= How it works =

Wrap any content with the `[cs_schedule]` shortcode and set a start and/or end date. The content will be hidden with `display:none` outside that window, so it stays in the DOM but invisible — perfect for banners inside carousels, seasonal sections, or time-limited promotions.

= Shortcode usage =

**Show content only during a specific period:**
`[cs_schedule start="2024-12-01 00:00" end="2024-12-31 23:59"]Your holiday banner[/cs_schedule]`

**Show content starting from a date (no end):**
`[cs_schedule start="2024-06-01 08:00"]New feature announcement[/cs_schedule]`

**Hide content after a date (no start):**
`[cs_schedule end="2024-05-31 23:59"]Early bird pricing[/cs_schedule]`

= Features =

* Works in **any editor**: Gutenberg, Elementor, Classic Editor, widgets, theme builders
* Works **inside carousels**, nested content, and complex layouts
* Schedule **entire posts and pages** via the meta box in the editor sidebar
* **Dashboard panel** showing all scheduled posts with their current status
* Dates respect your **site's configured timezone**
* Clean uninstall — removes all plugin data when deleted
* Translation-ready (`.pot` file included)

= Supported date formats =

* `2024-06-01 08:00` — date and time
* `2024-06-01` — date only (time defaults to 00:00:00)

= Who is this for? =

* Marketing teams running time-limited promotions
* Sites with seasonal content (holiday banners, event sections)
* Developers who need reliable, lightweight content scheduling without a page builder dependency

== Installation ==

1. Upload the `content-scheduler` folder to `/wp-content/plugins/`
2. Activate the plugin through the **Plugins** menu in WordPress
3. Use the `[cs_schedule]` shortcode in any post, page, or widget
4. Or open any post/page editor and set dates in the **Content Scheduler** meta box in the sidebar

== Frequently Asked Questions ==

= Does this work with Elementor? =

Yes. Add a **Shortcode** widget inside any Elementor section and paste your `[cs_schedule]` tag with the content inside it.

= Does this work inside carousels? =

Yes. Because the hidden content uses `display:none` instead of being removed from the HTML, carousel plugins keep their slide count consistent and won't break their layout.

= What timezone do the dates use? =

The plugin uses the timezone configured in **Settings > General** in your WordPress admin.

= Can I schedule entire posts and pages? =

Yes. Open any post or page in the editor and look for the **Content Scheduler** meta box in the right sidebar. Set start and/or end dates there.

= Where can I see all my scheduled content? =

Go to **CS Scheduler** in your WordPress admin menu. You'll see a table of all posts and pages with a schedule set, their dates, and their current status (Active, Scheduled, or Expired).

= Will the hidden content affect SEO? =

`display:none` content is generally not indexed by search engines. If your content is important for SEO, consider using the scheduling only for purely visual/promotional elements.

= What happens when I uninstall the plugin? =

All plugin settings and post meta are completely removed. No data is left behind.

== Screenshots ==

1. The [cs_schedule] shortcode used inside a page editor
2. The Content Scheduler meta box on a post editor sidebar
3. The admin dashboard showing all scheduled items

== Changelog ==

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.0.0 =
First stable release.
