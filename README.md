# Content Scheduler

Schedule any content to appear and disappear automatically. Works with **Gutenberg**, **Elementor**, **Classic Editor**, widgets, carousels and any HTML — no coding required.

---

## Features

- **Universal shortcode** — works in any editor or page builder
- **Post & page scheduling** — hide entire posts/pages outside a date window
- **Carousel & nested content safe** — uses `display:none` so layout never breaks
- **Admin dashboard** — see all scheduled content with live status (Active / Scheduled / Expired)
- **Timezone aware** — respects your WordPress timezone setting
- **Translation ready** — `.pot` file included
- **Clean uninstall** — removes all data when deleted

---

## Installation

**Via WordPress admin (recommended):**
1. Download the `.zip` from [Releases](https://github.com/joaoluis17/content-scheduler/releases)
2. Go to **Plugins > Add New > Upload Plugin**
3. Upload the `.zip` and click **Activate**

**Via FTP / file manager:**
1. Upload the `content-scheduler/` folder to `/wp-content/plugins/`
2. Go to **Plugins** in your WordPress admin and activate

---

## Usage

### Shortcode

Wrap any content with `[cs_schedule]` and set a `start` and/or `end` date:

```
[cs_schedule start="2024-12-01 00:00" end="2024-12-31 23:59"]
  Your content here — images, text, HTML, other shortcodes...
[/cs_schedule]
```

Both attributes are optional:

| Example | Behaviour |
|---------|-----------|
| `start="2024-06-01 08:00" end="2024-06-30 23:59"` | Visible only during that window |
| `start="2024-06-01 08:00"` | Appears from that date, never hides |
| `end="2024-05-31 23:59"` | Visible until that date, then hidden |

#### All attributes

| Attribute | Required | Description | Example |
|-----------|----------|-------------|---------|
| `start` | No | Date/time to start showing content | `2024-06-01 08:00` |
| `end` | No | Date/time to stop showing content | `2024-06-30 23:59` |
| `id` | No | Custom HTML `id` for the wrapper `<div>` | `promo-banner` |
| `class` | No | Extra CSS class(es) for the wrapper | `highlight sale` |

> Dates follow the format `Y-m-d H:i` or `Y-m-d`. Timezone is read from **Settings > General**.

---

### Scheduling entire posts or pages

Open any post or page in the editor and find the **Content Scheduler** meta box in the right sidebar. Set a start and/or end date — the entire page content will be hidden outside that window.

---

### Using with Elementor

1. Add a **Shortcode** widget to any section
2. Paste your `[cs_schedule]` tag with content inside it
3. The section will respect the schedule without breaking the layout

---

### Using inside carousels

Because hidden content uses `display:none` instead of being removed from the DOM, carousel plugins maintain their slide count and layout. Just wrap each slide's content with the shortcode:

```
[cs_schedule start="2024-06-01" end="2024-06-30"]
  [your-carousel-slide-content]
[/cs_schedule]
```

---

## Admin Dashboard

Navigate to **CS Scheduler** in your WordPress admin menu to see a full list of all posts and pages with a schedule set, along with their current status.

| Status | Meaning |
|--------|---------|
| 🟢 Active | Content is currently visible |
| 🔵 Scheduled | Content will appear in the future |
| 🔴 Expired | Schedule has ended, content is hidden |

---

## Project Structure

```
content-scheduler/
├── content-scheduler.php                          # Plugin bootstrap & header
├── uninstall.php                                  # Cleanup on uninstall
├── readme.txt                                     # WordPress.org readme
├── includes/
│   ├── class-content-scheduler.php               # Main singleton
│   ├── class-content-scheduler-shortcode.php     # [cs_schedule] shortcode
│   ├── class-content-scheduler-post-meta.php     # Post/page meta box
│   ├── class-content-scheduler-visibility.php    # Full-post hide logic
│   └── class-content-scheduler-admin.php         # Dashboard & admin UI
├── assets/
│   ├── css/content-scheduler.css                 # Front-end styles
│   ├── css/admin.css                             # Admin styles
│   └── js/admin.js                              # Admin scripts
└── languages/
    └── content-scheduler.pot                     # Translation template
```

---

## Requirements

- WordPress 5.9 or higher
- PHP 7.4 or higher

---

## Changelog

### 1.0.0
- Initial release

---

## Contributing

Contributions are welcome! Feel free to open an [issue](https://github.com/joaoluis17/content-scheduler/issues) or submit a pull request.

1. Fork the repository
2. Create your feature branch: `git checkout -b feature/my-feature`
3. Commit your changes: `git commit -m 'feat: add my feature'`
4. Push to the branch: `git push origin feature/my-feature`
5. Open a Pull Request

---

## License

This plugin is licensed under the [GPL v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

---

## Author

**Joao Luis Prado**
- GitHub: [@joaoluis17](https://github.com/joaoluis17)
- WordPress.org: [joaoluisprado](https://profiles.wordpress.org/joaoluisprado)