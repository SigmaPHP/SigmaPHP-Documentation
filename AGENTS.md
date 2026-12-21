# AGENTS.md

Project context and conventions for **SigmaPHP-Documentation**.

## Overview

This repository is the official SigmaPHP Framework documentation and blog site, built with **SigmaPHP Core** (`sigmaphp/sigmaphp-core`).

- **Routes**: [app/Routes/web.php](app/Routes/web.php)
  - `/` → `MainController@home`
  - `/about` → `MainController@about`
  - `/blog` (`blog.index`) → `BlogController@index`
  - `/blog/{slug}` (`blog.show`) → `BlogController@show`
  - `/docs/{version}/{category}` → `DocsController` (DB-backed docs)
- **Blog (Fully Static)**:
  - Controller & metadata registry: [app/Controllers/BlogController.php](app/Controllers/BlogController.php) (`getPosts()` returns posts ordered newest-first).
  - Listing view: [app/Views/blog.template.html](app/Views/blog.template.html) (shows 6 cards by default; remaining cards are hidden with `.is-hidden` and revealed in batches of 6 via the **Load More Posts** button).
  - Post views: `app/Views/posts/<slug>.template.html`.
  - SVG covers: `public/assets/images/blog/<cover>.svg`.
- **Layouts & Assets**:
  - Base layout: `app/Views/layout/base.template.html` (`head`, `header`, `footer`, `foot`).
  - Styles: `public/assets/css/style.css` (and minified `public/assets/css/style.min.css` used when `APP_ENV=production`).
  - Theme tokens: `--brand: #ffa500`, `--bg: #1a1a1a`, `--text: #e0e0e0`, `--muted: #b5b5b5`, `--border: #2a2a2a`.
  - Code highlighting (`highlight.js`) and `.copy-btn` / `.share-copy-btn` handlers for blog posts live in `app/Views/layout/foot.template.html`.

## SigmaPHP Gotchas & Conventions

1. **No `{% define %}` inside `{% block %}`**: Defining variables inside a block raises `TemplateParsingException` ("Variable defined inside local scope"). Place `{% define ... %}` at the top of the template before `{% block %}`.
2. **`{% asset(...) %}` inside loops**: The `asset` directive resolves its argument statically. Inside `{% for %}` loops, use `{% asset('assets/images/blog/') %}{{ $post['cover'] }}` instead of concatenating `$post['cover']` inside `{% asset(...) %}`.
3. **`current()` in `{{ ... }}`**: `current()` inside `{{ ... }}` invokes PHP's `current(array)` function, not the `{% current() %}` template directive. Build full URLs with `baseUrl() . '/blog/' . $post['slug']` when passing to PHP functions like `urlencode()`.
4. **Global `header` CSS**: `style.css` styles the `<header>` tag with `display: flex; justify-content: space-between;`. Use `<div class="blog-post-header">` for article titles so they span full width, with `<div class="blog-meta">` as a separate container below it.
5. **Escaping template syntax in code snippets**: Escape literal `{{` / `}}` / `{%` / `%}` in `<pre><code>` blocks as `&#123;&#123;`, `&#125;&#125;`, `&#123;%`, `%&#125;`, and HTML entities `&lt;`, `&gt;`, `&amp;`.
6. **Production CSS**: Whenever editing `public/assets/css/style.css`, regenerate `public/assets/css/style.min.css`.
7. **CLI route check**: Run `php bin/sigma-cli list:routes` to verify registered routes.
