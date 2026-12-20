<?php

use SigmaPHP\DB\Seeders\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * @return void
     */
    public function run()
    {
        $currentVersion = "'0.1.x'";
        $versionDetails = $this->fetch(
            'SELECT * FROM versions WHERE name = ' . $currentVersion
        );

        if (empty($versionDetails)) {
            throw new \Exception("Version {$currentVersion} is not found !");
        }

        $version = $versionDetails['id'];
        $index = 1;

        // !! Exception for the 80 characters line length rule !!
        $this->insert(
            'categories',
            [
                ['name' => 'Getting Started', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'Routing', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'HTTP', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'Views', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'Database', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'ORM', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'Dependency Injection', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'Console', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'Events', 'version_id' => $version, 'parent_id' => 0],
                ['name' => 'Misc', 'version_id' => $version, 'parent_id' => 0],

                // Getting Started
                ['name' => 'Introduction', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Installation', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Configurations', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Directory Structure', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Deployment', 'version_id' => $version, 'parent_id' => $index],

                // Routing
                ['name' => 'Basic Routes', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Middlewares', 'version_id' => $version, 'parent_id' => $index],

                // HTTP
                ['name' => 'Controllers', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Cookies', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Sessions', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Files', 'version_id' => $version, 'parent_id' => $index],

                // Views
                ['name' => 'Creating Templates', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Template Syntax', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Static Assets', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Shared Variables', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Custom Directives', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Error Pages', 'version_id' => $version, 'parent_id' => $index],

                // Database
                ['name' => 'Query Builder', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Migrations', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Seeders', 'version_id' => $version, 'parent_id' => $index],

                // ORM
                ['name' => 'Models', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Relations', 'version_id' => $version, 'parent_id' => $index],

                // Dependency Injection
                ['name' => 'Service Providers', 'version_id' => $version, 'parent_id' => ++$index],

                // Console
                ['name' => 'Creating Commands', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Command Features', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Available Utilities', 'version_id' => $version, 'parent_id' => $index],

                // Events
                ['name' => 'Defining Events', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Registering Listeners', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Dispatching Events', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Core Events', 'version_id' => $version, 'parent_id' => $index],

                // Misc
                ['name' => 'Helpers', 'version_id' => $version, 'parent_id' => ++$index],
                ['name' => 'Collections', 'version_id' => $version, 'parent_id' => $index],
                ['name' => 'Filesystem', 'version_id' => $version, 'parent_id' => $index],
            ]
        );
    }
}
