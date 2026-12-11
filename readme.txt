=== ICISB Hello Child ===

Child theme of Hello Elementor for IIUM Consultancy and Innovation Sdn. Bhd.
Requires PHP: 8.1
Template: hello-elementor

== Changelog ==

= 2.1.0 =
* Elementor default kit now follows the theme: one typeface, dark readable text, pill buttons with one accent colour. Works with any kit ID. Elementor no longer loads Google Fonts.
* One accent colour (blue). Gold stays only on small eyebrow labels. Buttons on dark bands are white.
* Home page with no hero slides shows a static hero with the company name as the page heading.
* Pillar cards share one surface and their buttons line up. The corporate training card no longer leaves blank space.
* Body text is 17 px or larger on phones.
* Empty states: the programmes page shows a short message and a Contact button. The home band is hidden when there are no programmes.
* News cards show a 16:9 image area (grey placeholder when there is no approved image). Stray spaces in excerpts are trimmed. View All is centred.
* Contact form is centred at a readable width. Single posts use a 68 character reading width and rounded images.
* Scroll reveal is quicker (0.4 s, 8 px, shorter stagger). Consent checkbox is larger.
* elementor/home.json no longer points to ICI-Local images. DOCS note: switch on Flexbox Container before import.

= 2.0.0 =
* New design. The header, footer and home page are built in Elementor (free) with the Ultimate Addons for Elementor header and footer module. The theme no longer prints them.
* New hero slider (Appearance > Hero Slider) and Site Options (Appearance > Site Options): cookie notice, maintenance mode, People page noindex, JSON export and import.
* New templates: consultancy and corporate training (single and hub), People, Legal, grouped search results, 404.
* Training programme list and cards use the plugin shortcodes through theme overrides in `icisb-core/`.
* Redesigned single post with an event block, archives and programme page.
* Requires the ICISB Core plugin API version 2.
* Motion on scroll (`icisb-reveal`), respects reduced motion.

= 1.0.1 =
* Theme updates from the public GitHub releases, using the bundled Plugin Update Checker library. No token is needed. Checks run only in wp-admin and WP-Cron.

= 1.0.0 =
* First version: header, footer, home page, programmes, registration, blog, calendar, about, clients and page templates.

== Credits ==

* Photos from Unsplash (Vitaly Gariev) and Pexels (fauxels, Yan Krukau, Beniam, Mikhail Nilov), under the Unsplash and Pexels licences.
* Inter font, SIL Open Font License 1.1.
* Plugin Update Checker 6.0 by Jānis Elsts (https://github.com/YahnisElsts/plugin-update-checker), MIT License, Copyright (c) 2023 Jānis Elsts. The licence text is in `lib/plugin-update-checker/license.txt`.
