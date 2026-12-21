---
name: create-blog-article
description: >-
  Create a new static blog article for the SigmaPHP-Documentation site,
  including its SVG cover, BlogController metadata entry, and post template view.
---

# Create a SigmaPHP Blog Article

Use this workflow when adding a new static blog post to `SigmaPHP-Documentation`.

## 1. Source Accurate Framework Details

- Browse `app/Views/docs/v0_1_x/` for the topic you are writing about and read the relevant `.template.html` doc file(s) so all class names, CLI commands (`./bin/sigma-cli ...`), config keys, and code examples match SigmaPHP v0.1.x.

## 2. Choose Post Metadata

Prepare:
- `slug`: lowercase kebab-case URL slug (e.g., `database-migrations-and-seeders`)
- `title`: clear article title
- `date`: `YYYY-MM-DD`
- `read_time`: e.g., `4 min read`
- `tag`: short category label (e.g., `Architecture`, `Routing`, `Views`, `Database`, `Events`, `Console`)
- `cover`: `<slug>.svg` (or concise `<topic>.svg`)
- `excerpt`: 1–2 sentence summary for the `/blog` card and meta description

## 3. Create the SVG Cover

Create `public/assets/images/blog/<cover>` matching the site's dark + orange aesthetic:
- `viewBox="0 0 800 420"`
- Background `#111111`, cards/containers `#1a1a1a` with `#2a2a2a` or `#ffa500` strokes
- Brand accent `#ffa500`, primary text `#e0e0e0`, secondary text `#b5b5b5`
- Monospace diagram/code visual illustrating the article's concept

## 4. Register the Post in `BlogController`

Add the new post entry to `BlogController::getPosts()` in `app/Controllers/BlogController.php` (keep entries ordered newest-first).

## 5. Create the Post View

Create `app/Views/posts/<slug>.template.html` using this exact structure:

```html
{% extend 'layout/base' %}

{% define $title = $post['title'] %}
{% define $description = $post['excerpt'] %}
{% define $keywords = "SigmaPHP, ..." %}

{% block 'content' %}

<article class="blog-post">
    <div class="blog-post-header">
        <h1>{{ $post['title'] }}</h1>
    </div>

    <div class="blog-meta">
        <span class="blog-tag">{{ $post['tag'] }}</span>
        <span><i class="bi bi-calendar3"></i> {{ $post['date'] }}</span>
        <span>{{ $post['read_time'] }}</span>
    </div>

    <div class="blog-post-cover">
        <img src="{% asset('assets/images/blog/' . $post['cover']) %}" alt="{{ $post['title'] }}" />
    </div>

    <div class="blog-post-content">
        <!-- Article paragraphs, <h2> sections, and .code-card snippets -->
        <div class="code-card">
            <button class="copy-btn" title="copy"><i class="bi bi-copy"></i></button>
            <pre><code class="language-php">&lt;?php
// Escape <, >, &, and any literal {{ or {% as &#123;&#123; / &#123;%</code></pre>
        </div>
    </div>

    <div class="blog-post-footer">
        <a href="/blog" class="blog-back-link">
            <i class="bi bi-arrow-left"></i> All Blog Posts
        </a>

        <div class="blog-share">
            <span class="blog-share-label">Share:</span>
            <a href="https://x.com/intent/tweet?text={{ urlencode($post['title']) }}&url={{ urlencode(baseUrl() . '/blog/' . $post['slug']) }}" target="_blank" rel="noopener" aria-label="Share on X" title="Share on X"><i class="bi bi-twitter-x"></i></a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(baseUrl() . '/blog/' . $post['slug']) }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn" title="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
            <a href="https://bsky.app/intent/compose?text={{ urlencode($post['title'] . ' ' . baseUrl() . '/blog/' . $post['slug']) }}" target="_blank" rel="noopener" aria-label="Share on Bluesky" title="Share on Bluesky"><i class="bi bi-bluesky"></i></a>
            <button type="button" class="share-copy-btn" aria-label="Copy link" title="Copy link"><i class="bi bi-link-45deg"></i></button>
        </div>
    </div>
</article>

{% end_block %}
```

## 6. Verify

Run a quick CLI render check to ensure the template compiles and renders without errors:

```bash
php -r 'require "vendor/autoload.php"; $_SERVER["HTTP_HOST"]="localhost"; $_SERVER["REQUEST_URI"]="/blog/<slug>"; new \SigmaPHP\Core\App\Kernel(); ob_start(); (new \App\Controllers\BlogController())->show("<slug>"); $out = ob_get_clean(); echo strpos($out, "blog-share") !== false ? "OK\n" : "FAIL\n";'
```
