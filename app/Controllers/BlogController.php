<?php

namespace App\Controllers;

use SigmaPHP\Core\Controllers\BaseController;
use SigmaPHP\Core\Http\Response;

class BlogController extends BaseController
{
    /**
     * Static list of blog posts ordered newest first.
     *
     * @return array<int, array<string, string>>
     */
    private function getPosts()
    {
        // !! Exception for the 80 characters line length rule !!
        return [
            [
                'slug' => 'zero-magic-architecture-in-sigmaphp',
                'title' => 'Zero-Magic Architecture: How SigmaPHP Bootstraps a Request',
                'date' => '2026-12-15',
                'read_time' => '5 min read',
                'tag' => 'Architecture',
                'cover' => 'zero-magic-architecture.svg',
                'excerpt' => 'Explore SigmaPHP\'s transparent request lifecycle—from Kernel initialization and Service Providers to the DI Container, Router, and Controller response.',
            ],
            [
                'slug' => 'explicit-routing-and-middlewares',
                'title' => 'Explicit Routing & Middlewares in SigmaPHP',
                'date' => '2026-11-28',
                'read_time' => '4 min read',
                'tag' => 'Routing',
                'cover' => 'explicit-routing.svg',
                'excerpt' => 'Learn how SigmaPHP uses plain PHP arrays for predictable route definitions, named routes, dynamic parameters, and clean middleware pipelines.',
            ],
            [
                'slug' => 'building-views-with-sigma-template-engine',
                'title' => 'Mastering the SigmaPHP Template Engine',
                'date' => '2026-11-10',
                'read_time' => '6 min read',
                'tag' => 'Views',
                'cover' => 'template-engine.svg',
                'excerpt' => 'Build modular, readable HTML templates using SigmaPHP\'s bracket syntax, layout inheritance, blocks, shared variables, and custom directives.',
            ],
            [
                'slug' => 'database-orm-vs-query-builder',
                'title' => 'Choosing Between SigmaPHP ORM and Query Builder',
                'date' => '2026-10-22',
                'read_time' => '5 min read',
                'tag' => 'Database',
                'cover' => 'orm-vs-query-builder.svg',
                'excerpt' => 'Understand when to reach for BaseModel objects and relations versus the lightweight Query Builder for direct associative-array queries.',
            ],
            [
                'slug' => 'event-driven-workflows-with-psr14-events',
                'title' => 'Event-Driven Workflows with PSR-14 Events',
                'date' => '2026-10-05',
                'read_time' => '4 min read',
                'tag' => 'Events',
                'cover' => 'psr14-events.svg',
                'excerpt' => 'Decouple side effects like logging and notifications using SigmaPHP\'s synchronous PSR-14 event dispatcher and listener classes.',
            ],
            [
                'slug' => 'building-cli-tools-with-sigma-console',
                'title' => 'Building Custom CLI Commands with SigmaPHP Console',
                'date' => '2026-09-18',
                'read_time' => '5 min read',
                'tag' => 'Console',
                'cover' => 'sigma-console.svg',
                'excerpt' => 'Create structured command-line utilities in minutes by extending SigmaPHP\\Console\\Command with arguments, options, and formatted output.',
            ],
            [
                'slug' => 'database-migrations-and-seeders',
                'title' => 'Managing Schema Changes with SigmaPHP Migrations & Seeders',
                'date' => '2026-09-02',
                'read_time' => '4 min read',
                'tag' => 'Database',
                'cover' => 'migrations-seeders.svg',
                'excerpt' => 'Design, version, and populate your database tables in pure PHP using SigmaPHP migrations, seeders, and sigma-cli generators.',
            ],
        ];
    }

    /**
     * Blog listing page.
     *
     * @return Response
     */
    public function index()
    {
        $posts = $this->getPosts();

        return $this->render('blog', compact('posts'));
    }

    /**
     * Single blog post page.
     *
     * @param string $slug
     * @return Response
     */
    public function show($slug)
    {
        $post = null;

        foreach ($this->getPosts() as $item) {
            if ($item['slug'] === $slug) {
                $post = $item;
                break;
            }
        }

        if ($post === null) {
            return $this->error(404);
        }

        $viewPath = rootPath(
            concatPath(config('app.views_path'), "posts/{$slug}.template.html")
        );

        if (!file_exists($viewPath)) {
            return $this->error(404);
        }

        return $this->render("posts/{$slug}", compact('post'));
    }
}
