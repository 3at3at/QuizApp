<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Option::truncate();
        Question::truncate();
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $questionBank = $this->questionBank();

        foreach ($questionBank as $categoryName => $difficultySets) {
            $category = Category::create(['name' => $categoryName]);

            foreach ($difficultySets as $difficulty => $questions) {
                if (count($questions) < 20) {
                    throw new \RuntimeException("{$categoryName} {$difficulty} needs at least 20 questions.");
                }

                foreach ($questions as $questionData) {
                    $question = Question::create([
                        'category_id' => $category->id,
                        'difficulty' => $difficulty,
                        'text' => $questionData['text'],
                    ]);

                    $options = $questionData['options'];
                    shuffle($options);

                    foreach ($options as $optionData) {
                        Option::create([
                            'question_id' => $question->id,
                            'text' => $optionData['text'],
                            'is_correct' => $optionData['is_correct'],
                        ]);
                    }
                }
            }
        }
    }

    private function questionBank(): array
    {
        return [
            'Laravel' => [
                'easy' => $this->laravelEasy(),
                'medium' => $this->laravelMedium(),
                'hard' => $this->laravelHard(),
            ],
            'Java' => [
                'easy' => $this->javaEasy(),
                'medium' => $this->javaMedium(),
                'hard' => $this->javaHard(),
            ],
            '.NET' => [
                'easy' => $this->dotnetEasy(),
                'medium' => $this->dotnetMedium(),
                'hard' => $this->dotnetHard(),
            ],
        ];
    }

    private function laravelEasy(): array
    {
        return [
            [
                'text' => 'Which file stores default environment values for a new Laravel install?',
                'options' => [
                    ['text' => '.env.example', 'is_correct' => true],
                    ['text' => 'config/app.php', 'is_correct' => false],
                    ['text' => 'bootstrap/app.php', 'is_correct' => false],
                    ['text' => 'resources/.env', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Where do web routes live in a standard Laravel project?',
                'options' => [
                    ['text' => 'routes/web.php', 'is_correct' => true],
                    ['text' => 'app/Http/routes.php', 'is_correct' => false],
                    ['text' => 'routes/api.php', 'is_correct' => false],
                    ['text' => 'config/routes.php', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What Artisan command starts the built-in development server?',
                'options' => [
                    ['text' => 'php artisan serve', 'is_correct' => true],
                    ['text' => 'php artisan start', 'is_correct' => false],
                    ['text' => 'composer run dev', 'is_correct' => false],
                    ['text' => 'npm run serve', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which command generates a controller named PostController?',
                'options' => [
                    ['text' => 'php artisan make:controller PostController', 'is_correct' => true],
                    ['text' => 'php artisan create:controller Post', 'is_correct' => false],
                    ['text' => 'composer controller PostController', 'is_correct' => false],
                    ['text' => 'php artisan controller Post', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Where are Blade view files stored by default?',
                'options' => [
                    ['text' => 'resources/views', 'is_correct' => true],
                    ['text' => 'resources/templates', 'is_correct' => false],
                    ['text' => 'app/Views', 'is_correct' => false],
                    ['text' => 'storage/views', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which file controls the application timezone setting?',
                'options' => [
                    ['text' => 'config/app.php', 'is_correct' => true],
                    ['text' => 'config/time.php', 'is_correct' => false],
                    ['text' => 'config/env.php', 'is_correct' => false],
                    ['text' => 'bootstrap/config.php', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you generate a new application key?',
                'options' => [
                    ['text' => 'php artisan key:generate', 'is_correct' => true],
                    ['text' => 'php artisan make:key', 'is_correct' => false],
                    ['text' => 'composer key:make', 'is_correct' => false],
                    ['text' => 'php artisan key:create', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which directory stores Laravel logs by default?',
                'options' => [
                    ['text' => 'storage/logs', 'is_correct' => true],
                    ['text' => 'resources/logs', 'is_correct' => false],
                    ['text' => 'bootstrap/logs', 'is_correct' => false],
                    ['text' => 'public/logs', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What command runs outstanding database migrations?',
                'options' => [
                    ['text' => 'php artisan migrate', 'is_correct' => true],
                    ['text' => 'php artisan db:migrate', 'is_correct' => false],
                    ['text' => 'composer migrate', 'is_correct' => false],
                    ['text' => 'php artisan schema:update', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which Artisan command opens an interactive REPL?',
                'options' => [
                    ['text' => 'php artisan tinker', 'is_correct' => true],
                    ['text' => 'php artisan repl', 'is_correct' => false],
                    ['text' => 'php artisan console', 'is_correct' => false],
                    ['text' => 'php artisan interact', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which helper retrieves an environment value with a default?',
                'options' => [
                    ['text' => 'env()', 'is_correct' => true],
                    ['text' => 'config()', 'is_correct' => false],
                    ['text' => 'setting()', 'is_correct' => false],
                    ['text' => 'option()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Blade templates typically use which file extension?',
                'options' => [
                    ['text' => '.blade.php', 'is_correct' => true],
                    ['text' => '.blade.html', 'is_correct' => false],
                    ['text' => '.tpl.php', 'is_correct' => false],
                    ['text' => '.view.php', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which directory is publicly accessible for assets?',
                'options' => [
                    ['text' => 'public/', 'is_correct' => true],
                    ['text' => 'resources/', 'is_correct' => false],
                    ['text' => 'storage/app/public', 'is_correct' => false],
                    ['text' => 'vendor/', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What command lists all registered routes?',
                'options' => [
                    ['text' => 'php artisan route:list', 'is_correct' => true],
                    ['text' => 'php artisan list:routes', 'is_correct' => false],
                    ['text' => 'composer routes', 'is_correct' => false],
                    ['text' => 'php artisan show:routes', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which helper returns the current authenticated user?',
                'options' => [
                    ['text' => 'auth()->user()', 'is_correct' => true],
                    ['text' => 'Auth::current()', 'is_correct' => false],
                    ['text' => 'user()', 'is_correct' => false],
                    ['text' => 'session()->user()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which directory contains Eloquent models by default?',
                'options' => [
                    ['text' => 'app/Models', 'is_correct' => true],
                    ['text' => 'app/Entities', 'is_correct' => false],
                    ['text' => 'database/Models', 'is_correct' => false],
                    ['text' => 'resources/models', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you regenerate Composer autoload files?',
                'options' => [
                    ['text' => 'composer dump-autoload', 'is_correct' => true],
                    ['text' => 'composer autoload', 'is_correct' => false],
                    ['text' => 'php artisan autoload', 'is_correct' => false],
                    ['text' => 'npm run autoload', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which config controls database connections?',
                'options' => [
                    ['text' => 'config/database.php', 'is_correct' => true],
                    ['text' => 'config/db.php', 'is_correct' => false],
                    ['text' => 'config/schema.php', 'is_correct' => false],
                    ['text' => 'database/config.php', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What helper redirects the user to a named route?',
                'options' => [
                    ['text' => 'return redirect()->route()', 'is_correct' => true],
                    ['text' => 'return route()->redirect()', 'is_correct' => false],
                    ['text' => 'return view()->route()', 'is_correct' => false],
                    ['text' => 'return url()->redirect()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which Artisan command refreshes migrations and seeds?',
                'options' => [
                    ['text' => 'php artisan migrate:fresh --seed', 'is_correct' => true],
                    ['text' => 'php artisan migrate:reset --seed', 'is_correct' => false],
                    ['text' => 'php artisan db:refresh', 'is_correct' => false],
                    ['text' => 'php artisan seed:migrate', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function laravelMedium(): array
    {
        return [
            [
                'text' => 'Which interface should a form request extend to authorize input validation?',
                'options' => [
                    ['text' => '\Illuminate\Foundation\Http\FormRequest', 'is_correct' => true],
                    ['text' => '\Illuminate\Http\RequestValidator', 'is_correct' => false],
                    ['text' => '\Illuminate\Routing\FormAuthorizer', 'is_correct' => false],
                    ['text' => '\Illuminate\Foundation\Validation\Request', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Route model binding resolves models by default using which column?',
                'options' => [
                    ['text' => 'Primary key id column', 'is_correct' => true],
                    ['text' => 'Slug column', 'is_correct' => false],
                    ['text' => 'UUID column', 'is_correct' => false],
                    ['text' => 'Timestamp column', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method defines a local Eloquent scope?',
                'options' => [
                    ['text' => 'public function scopePublished($query)', 'is_correct' => true],
                    ['text' => 'public function scope($query)', 'is_correct' => false],
                    ['text' => 'protected function scopePublished()', 'is_correct' => false],
                    ['text' => 'public static function scopePublished()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What does the queued job middleware WithoutOverlapping prevent?',
                'options' => [
                    ['text' => 'Running the same job concurrently', 'is_correct' => true],
                    ['text' => 'Retrying failed jobs', 'is_correct' => false],
                    ['text' => 'Dispatching chained jobs', 'is_correct' => false],
                    ['text' => 'Serializing closures within jobs', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which cache driver stores data in memory across requests on Linux?',
                'options' => [
                    ['text' => 'Redis', 'is_correct' => true],
                    ['text' => 'File', 'is_correct' => false],
                    ['text' => 'Array', 'is_correct' => false],
                    ['text' => 'Null', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you define a policy mapping for a model?',
                'options' => [
                    ['text' => 'In AuthServiceProvider::$policies', 'is_correct' => true],
                    ['text' => 'In RouteServiceProvider::$policies', 'is_correct' => false],
                    ['text' => 'In config/auth.php policies array', 'is_correct' => false],
                    ['text' => 'Via php artisan policy:map', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What method on a collection chunks it into smaller collections?',
                'options' => [
                    ['text' => 'chunk()', 'is_correct' => true],
                    ['text' => 'split()', 'is_correct' => false],
                    ['text' => 'partition()', 'is_correct' => false],
                    ['text' => 'divide()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which blade directive prevents double-escaping when printing HTML?',
                'options' => [
                    ['text' => '{!! !!}', 'is_correct' => true],
                    ['text' => '{{ }}', 'is_correct' => false],
                    ['text' => '@html()', 'is_correct' => false],
                    ['text' => '@raw()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which helper broadcasts events over Pusher/WebSockets?',
                'options' => [
                    ['text' => 'broadcast()', 'is_correct' => true],
                    ['text' => 'eventStream()', 'is_correct' => false],
                    ['text' => 'socket()', 'is_correct' => false],
                    ['text' => 'push()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you prevent mass-assignment vulnerabilities on a model?',
                'options' => [
                    ['text' => 'Define $fillable or $guarded properties', 'is_correct' => true],
                    ['text' => 'Disable timestamps', 'is_correct' => false],
                    ['text' => 'Use soft deletes', 'is_correct' => false],
                    ['text' => 'Hash all attributes', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method on a migration rolls back only the last batch?',
                'options' => [
                    ['text' => 'php artisan migrate:rollback', 'is_correct' => true],
                    ['text' => 'php artisan migrate:reset', 'is_correct' => false],
                    ['text' => 'php artisan migrate:refresh', 'is_correct' => false],
                    ['text' => 'php artisan migrate:undo', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you eager load a nested relationship?',
                'options' => [
                    ['text' => 'Model::with(\'comments.author\')->get()', 'is_correct' => true],
                    ['text' => 'Model::withNested()', 'is_correct' => false],
                    ['text' => 'Model::loadTree()', 'is_correct' => false],
                    ['text' => 'Model::withRelation()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which Blade directive pushes content into a named stack?',
                'options' => [
                    ['text' => '@push', 'is_correct' => true],
                    ['text' => '@stack', 'is_correct' => false],
                    ['text' => '@section', 'is_correct' => false],
                    ['text' => '@include', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What command publishes vendor assets for a specific provider?',
                'options' => [
                    ['text' => 'php artisan vendor:publish', 'is_correct' => true],
                    ['text' => 'php artisan assets:publish', 'is_correct' => false],
                    ['text' => 'composer publish', 'is_correct' => false],
                    ['text' => 'php artisan vendor:assets', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which queue driver is recommended for production workloads?',
                'options' => [
                    ['text' => 'Redis or database/beanstalkd', 'is_correct' => true],
                    ['text' => 'sync', 'is_correct' => false],
                    ['text' => 'log', 'is_correct' => false],
                    ['text' => 'array', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you transform models when returning JSON from an API?',
                'options' => [
                    ['text' => 'Use Laravel API Resource classes', 'is_correct' => true],
                    ['text' => 'Use Blade partials', 'is_correct' => false],
                    ['text' => 'Only with Eloquent accessors', 'is_correct' => false],
                    ['text' => 'Return raw arrays only', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method registers a singleton in the service container?',
                'options' => [
                    ['text' => '$this->app->singleton()', 'is_correct' => true],
                    ['text' => '$this->app->once()', 'is_correct' => false],
                    ['text' => '$this->app->static()', 'is_correct' => false],
                    ['text' => '$this->app->single()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you create a custom Blade directive?',
                'options' => [
                    ['text' => 'Blade::directive()', 'is_correct' => true],
                    ['text' => 'Blade::macro()', 'is_correct' => false],
                    ['text' => 'Blade::extend()', 'is_correct' => false],
                    ['text' => 'Blade::custom()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which command clears cached config, routes, and views?',
                'options' => [
                    ['text' => 'php artisan optimize:clear', 'is_correct' => true],
                    ['text' => 'php artisan cache:flush', 'is_correct' => false],
                    ['text' => 'php artisan clear:all', 'is_correct' => false],
                    ['text' => 'php artisan optimize:reset', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What built-in middleware protects against CSRF attacks?',
                'options' => [
                    ['text' => 'VerifyCsrfToken', 'is_correct' => true],
                    ['text' => 'EncryptCookies', 'is_correct' => false],
                    ['text' => 'TrimStrings', 'is_correct' => false],
                    ['text' => 'ThrottleRequests', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function laravelHard(): array
    {
        return [
            [
                'text' => 'Which component handles job batching with callbacks for progress and completion?',
                'options' => [
                    ['text' => 'Bus::batch()', 'is_correct' => true],
                    ['text' => 'Queue::group()', 'is_correct' => false],
                    ['text' => 'Dispatch::bulk()', 'is_correct' => false],
                    ['text' => 'Pipeline::batch()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you customize Octane to run a task every request in Swoole mode?',
                'options' => [
                    ['text' => 'Register a RequestReceived listener via Octane events', 'is_correct' => true],
                    ['text' => 'Add logic inside Kernel::handle()', 'is_correct' => false],
                    ['text' => 'Override HttpKernel middleware stack', 'is_correct' => false],
                    ['text' => 'Modify public/index.php only', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the primary benefit of using value objects with Eloquent casts?',
                'options' => [
                    ['text' => 'Encapsulate domain logic around a single column', 'is_correct' => true],
                    ['text' => 'Automatically encrypt values', 'is_correct' => false],
                    ['text' => 'Improve query performance by default', 'is_correct' => false],
                    ['text' => 'Generate migrations automatically', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method lazily loads relationships to avoid N+1 queries at render-time?',
                'options' => [
                    ['text' => '$model->loadMissing()', 'is_correct' => true],
                    ['text' => '$model->warm()', 'is_correct' => false],
                    ['text' => '$model->hydrate()', 'is_correct' => false],
                    ['text' => '$model->cache()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you ensure queued jobs maintain tenant context in a multi-tenant app?',
                'options' => [
                    ['text' => 'Use custom middleware that sets tenant data during job processing', 'is_correct' => true],
                    ['text' => 'Dispatch jobs synchronously only', 'is_correct' => false],
                    ['text' => 'Disable queue workers completely', 'is_correct' => false],
                    ['text' => 'Implement ShouldBeUnique only', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which tool inspects slow queries by sampling SQL events?',
                'options' => [
                    ['text' => 'Laravel Telescope', 'is_correct' => true],
                    ['text' => 'Laravel Dusk', 'is_correct' => false],
                    ['text' => 'Laravel Socialite', 'is_correct' => false],
                    ['text' => 'Laravel Sail', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What approach lets you serialize closures when dispatching to queues?',
                'options' => [
                    ['text' => 'Use laravel/serializable-closure', 'is_correct' => true],
                    ['text' => 'Enable OPCache JIT', 'is_correct' => false],
                    ['text' => 'Set queue driver to sync', 'is_correct' => false],
                    ['text' => 'Wrap closure in try/catch', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you prevent resource controllers from exposing dangerous actions in production?',
                'options' => [
                    ['text' => 'Use only() or except() when defining resource routes', 'is_correct' => true],
                    ['text' => 'Disable CSRF middleware', 'is_correct' => false],
                    ['text' => 'Move controllers to a different namespace', 'is_correct' => false],
                    ['text' => 'Register controllers inside config/app.php', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which strategy minimizes memory usage when exporting millions of rows via Eloquent?',
                'options' => [
                    ['text' => 'Use chunkById() and stream results to the client', 'is_correct' => true],
                    ['text' => 'Load all results then paginate', 'is_correct' => false],
                    ['text' => 'Disable eager loading', 'is_correct' => false],
                    ['text' => 'Cast numeric columns to string', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you register a custom pipeline stage for HTTP requests?',
                'options' => [
                    ['text' => 'Define middleware and add it to Kernel::$middlewarePriority', 'is_correct' => true],
                    ['text' => 'Override RouteServiceProvider::map()', 'is_correct' => false],
                    ['text' => 'Modify composer.json autoload scripts', 'is_correct' => false],
                    ['text' => 'Update .env with PIPELINE_STAGE', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which caching pattern combines tags with rememberForever for dependent invalidation?',
                'options' => [
                    ['text' => 'Cache::tags([...])->rememberForever()', 'is_correct' => true],
                    ['text' => 'Cache::group()->forever()', 'is_correct' => false],
                    ['text' => 'Cache::setTagged()', 'is_correct' => false],
                    ['text' => 'Cache::linked()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'When customizing broadcasting drivers, which contract must the broadcaster implement?',
                'options' => [
                    ['text' => '\Illuminate\Contracts\Broadcasting\Broadcaster', 'is_correct' => true],
                    ['text' => '\Illuminate\Contracts\Queue\ShouldBroadcastNow', 'is_correct' => false],
                    ['text' => '\Illuminate\Contracts\Support\Arrayable', 'is_correct' => false],
                    ['text' => '\Illuminate\Contracts\Events\Dispatcher', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you register per-tenant database connections dynamically?',
                'options' => [
                    ['text' => 'Call DB::purge() then Config::set() before reconnecting', 'is_correct' => true],
                    ['text' => 'Edit config/database.php and rerun composer dump', 'is_correct' => false],
                    ['text' => 'Run php artisan config:cache each request', 'is_correct' => false],
                    ['text' => 'Override ConnectionFactory core class', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What technique provides per-request scoped singletons under Octane?',
                'options' => [
                    ['text' => 'Use scoped() bindings in the service container', 'is_correct' => true],
                    ['text' => 'Register services as transient', 'is_correct' => false],
                    ['text' => 'Use static facades only', 'is_correct' => false],
                    ['text' => 'Disable Octane’s coroutine handling', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method lets you map columns to DTOs when using Query Builder?',
                'options' => [
                    ['text' => '->through(fn ($row) => new Dto($row))', 'is_correct' => true],
                    ['text' => '->mapInto()', 'is_correct' => false],
                    ['text' => '->dto()', 'is_correct' => false],
                    ['text' => '->asObject()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you encrypt model attributes transparently?',
                'options' => [
                    ['text' => 'Use Eloquent cast type encrypted:attribute', 'is_correct' => true],
                    ['text' => 'Store values as base64 strings', 'is_correct' => false],
                    ['text' => 'Enable database TDE feature', 'is_correct' => false],
                    ['text' => 'Use hashed columns', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What approach lets you inspect SQL for a single request without Telescope?',
                'options' => [
                    ['text' => 'DB::listen and log the incoming query data', 'is_correct' => true],
                    ['text' => 'Enable APP_DEBUG=false', 'is_correct' => false],
                    ['text' => 'Run php artisan sql:log', 'is_correct' => false],
                    ['text' => 'Use config/database.php debug flag', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which component handles automatic pruning of stale Sanctum tokens?',
                'options' => [
                    ['text' => 'Sanctum’s built-in prune command scheduled in Kernel', 'is_correct' => true],
                    ['text' => 'Passport migration scripts', 'is_correct' => false],
                    ['text' => 'AuthServiceProvider boot method', 'is_correct' => false],
                    ['text' => 'RouteServiceProvider map method', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you ensure pivot table attributes are cast on many-to-many relationships?',
                'options' => [
                    ['text' => 'Define withPivot and withTimestamps, then use ->using() custom model', 'is_correct' => true],
                    ['text' => 'Cast them on the parent model', 'is_correct' => false],
                    ['text' => 'Modify database driver', 'is_correct' => false],
                    ['text' => 'Pivot attributes cannot be cast', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the best way to reuse pipeline steps between HTTP and command bus layers?',
                'options' => [
                    ['text' => 'Wrap shared logic in invokable classes registered as middleware', 'is_correct' => true],
                    ['text' => 'Use macros on the Router', 'is_correct' => false],
                    ['text' => 'Store closures in config files', 'is_correct' => false],
                    ['text' => 'Write global helpers for each pipeline', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function javaEasy(): array
    {
        return [
            [
                'text' => 'Which keyword defines a class in Java?',
                'options' => [
                    ['text' => 'class', 'is_correct' => true],
                    ['text' => 'struct', 'is_correct' => false],
                    ['text' => 'object', 'is_correct' => false],
                    ['text' => 'record', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which package contains the ArrayList class?',
                'options' => [
                    ['text' => 'java.util', 'is_correct' => true],
                    ['text' => 'java.lang', 'is_correct' => false],
                    ['text' => 'java.io', 'is_correct' => false],
                    ['text' => 'java.net', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method is the entry point of a Java application?',
                'options' => [
                    ['text' => 'public static void main(String[] args)', 'is_correct' => true],
                    ['text' => 'public void start()', 'is_correct' => false],
                    ['text' => 'init()', 'is_correct' => false],
                    ['text' => 'run()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which keyword prevents a variable from being reassigned?',
                'options' => [
                    ['text' => 'final', 'is_correct' => true],
                    ['text' => 'static', 'is_correct' => false],
                    ['text' => 'const', 'is_correct' => false],
                    ['text' => 'immutable', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which exception type must be declared or handled?',
                'options' => [
                    ['text' => 'Checked exceptions', 'is_correct' => true],
                    ['text' => 'Runtime exceptions', 'is_correct' => false],
                    ['text' => 'Errors', 'is_correct' => false],
                    ['text' => 'AssertionErrors', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which operator compares object references for equality?',
                'options' => [
                    ['text' => '==', 'is_correct' => true],
                    ['text' => 'equals()', 'is_correct' => false],
                    ['text' => 'compareTo()', 'is_correct' => false],
                    ['text' => 'instanceof', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the default value of an uninitialized int field?',
                'options' => [
                    ['text' => '0', 'is_correct' => true],
                    ['text' => 'null', 'is_correct' => false],
                    ['text' => 'undefined', 'is_correct' => false],
                    ['text' => 'NaN', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which collection does not allow duplicate elements?',
                'options' => [
                    ['text' => 'HashSet', 'is_correct' => true],
                    ['text' => 'ArrayList', 'is_correct' => false],
                    ['text' => 'LinkedList', 'is_correct' => false],
                    ['text' => 'Vector', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which statement correctly imports the Scanner class?',
                'options' => [
                    ['text' => 'import java.util.Scanner;', 'is_correct' => true],
                    ['text' => 'include java.util.Scanner;', 'is_correct' => false],
                    ['text' => 'using java.util.Scanner;', 'is_correct' => false],
                    ['text' => 'require java.util.Scanner;', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which type represents a single 16-bit Unicode character?',
                'options' => [
                    ['text' => 'char', 'is_correct' => true],
                    ['text' => 'byte', 'is_correct' => false],
                    ['text' => 'short', 'is_correct' => false],
                    ['text' => 'string', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which keyword creates a new object instance?',
                'options' => [
                    ['text' => 'new', 'is_correct' => true],
                    ['text' => 'create', 'is_correct' => false],
                    ['text' => 'instantiate', 'is_correct' => false],
                    ['text' => 'make', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method converts a string to an integer?',
                'options' => [
                    ['text' => 'Integer.parseInt()', 'is_correct' => true],
                    ['text' => 'String.toInt()', 'is_correct' => false],
                    ['text' => 'Parse.int()', 'is_correct' => false],
                    ['text' => 'Integer.toString()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which java.lang package class represents arbitrary-precision integers?',
                'options' => [
                    ['text' => 'BigInteger', 'is_correct' => true],
                    ['text' => 'BigDecimal', 'is_correct' => false],
                    ['text' => 'Double', 'is_correct' => false],
                    ['text' => 'Float', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which loop executes at least once regardless of condition?',
                'options' => [
                    ['text' => 'do-while loop', 'is_correct' => true],
                    ['text' => 'while loop', 'is_correct' => false],
                    ['text' => 'for loop', 'is_correct' => false],
                    ['text' => 'enhanced for loop', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What keyword inherits from a superclass?',
                'options' => [
                    ['text' => 'extends', 'is_correct' => true],
                    ['text' => 'implements', 'is_correct' => false],
                    ['text' => 'inherits', 'is_correct' => false],
                    ['text' => 'derives', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which access modifier allows visibility only within the same package?',
                'options' => [
                    ['text' => 'Package-private (default)', 'is_correct' => true],
                    ['text' => 'public', 'is_correct' => false],
                    ['text' => 'private', 'is_correct' => false],
                    ['text' => 'protected', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which keyword defines an interface implementation?',
                'options' => [
                    ['text' => 'implements', 'is_correct' => true],
                    ['text' => 'extends', 'is_correct' => false],
                    ['text' => 'includes', 'is_correct' => false],
                    ['text' => 'adopts', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which class wraps primitive boolean values?',
                'options' => [
                    ['text' => 'Boolean', 'is_correct' => true],
                    ['text' => 'Bool', 'is_correct' => false],
                    ['text' => 'Binary', 'is_correct' => false],
                    ['text' => 'Logic', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What keyword exits a loop early?',
                'options' => [
                    ['text' => 'break', 'is_correct' => true],
                    ['text' => 'stop', 'is_correct' => false],
                    ['text' => 'exit', 'is_correct' => false],
                    ['text' => 'halt', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method compares strings ignoring case?',
                'options' => [
                    ['text' => 'equalsIgnoreCase()', 'is_correct' => true],
                    ['text' => 'compareIgnoreCase()', 'is_correct' => false],
                    ['text' => 'equalsCaseInsensitive()', 'is_correct' => false],
                    ['text' => 'match()', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function javaMedium(): array
    {
        return [
            [
                'text' => 'Which functional interface represents a boolean-valued function of one argument?',
                'options' => [
                    ['text' => 'Predicate<T>', 'is_correct' => true],
                    ['text' => 'Function<T, R>', 'is_correct' => false],
                    ['text' => 'Supplier<T>', 'is_correct' => false],
                    ['text' => 'Consumer<T>', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What does the volatile keyword guarantee for a field?',
                'options' => [
                    ['text' => 'Reads and writes go directly to main memory', 'is_correct' => true],
                    ['text' => 'Atomic increments', 'is_correct' => false],
                    ['text' => 'Synchronization across all blocks', 'is_correct' => false],
                    ['text' => 'Lazy initialization', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which Stream operation is terminal?',
                'options' => [
                    ['text' => 'collect()', 'is_correct' => true],
                    ['text' => 'map()', 'is_correct' => false],
                    ['text' => 'filter()', 'is_correct' => false],
                    ['text' => 'peek()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What does Optional.orElseGet() accept?',
                'options' => [
                    ['text' => 'A Supplier used lazily when the Optional is empty', 'is_correct' => true],
                    ['text' => 'A default value evaluated immediately', 'is_correct' => false],
                    ['text' => 'A Runnable executed regardless of value', 'is_correct' => false],
                    ['text' => 'A Predicate for filtering', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which collection preserves insertion order and allows null keys?',
                'options' => [
                    ['text' => 'LinkedHashMap', 'is_correct' => true],
                    ['text' => 'HashMap', 'is_correct' => false],
                    ['text' => 'TreeMap', 'is_correct' => false],
                    ['text' => 'ConcurrentHashMap', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method shuts down an ExecutorService gracefully?',
                'options' => [
                    ['text' => 'shutdown()', 'is_correct' => true],
                    ['text' => 'stop()', 'is_correct' => false],
                    ['text' => 'terminate()', 'is_correct' => false],
                    ['text' => 'close()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What must a resource implement to be used in try-with-resources?',
                'options' => [
                    ['text' => 'AutoCloseable', 'is_correct' => true],
                    ['text' => 'Serializable', 'is_correct' => false],
                    ['text' => 'Cloneable', 'is_correct' => false],
                    ['text' => 'Comparable', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which package introduced non-blocking I/O classes such as Path and Files?',
                'options' => [
                    ['text' => 'java.nio.file', 'is_correct' => true],
                    ['text' => 'java.io.path', 'is_correct' => false],
                    ['text' => 'java.nio.io', 'is_correct' => false],
                    ['text' => 'java.util.file', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which class is preferred for building mutable strings in single-threaded contexts?',
                'options' => [
                    ['text' => 'StringBuilder', 'is_correct' => true],
                    ['text' => 'StringBuffer', 'is_correct' => false],
                    ['text' => 'StringJoiner', 'is_correct' => false],
                    ['text' => 'Formatter', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What method must enums override to customize string output?',
                'options' => [
                    ['text' => 'toString()', 'is_correct' => true],
                    ['text' => 'name()', 'is_correct' => false],
                    ['text' => 'values()', 'is_correct' => false],
                    ['text' => 'ordinal()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you group stream elements by a classifier function?',
                'options' => [
                    ['text' => 'Collectors.groupingBy()', 'is_correct' => true],
                    ['text' => 'Collectors.partition()', 'is_correct' => false],
                    ['text' => 'Collectors.bundle()', 'is_correct' => false],
                    ['text' => 'Collectors.aggregate()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which class represents an immutable date without time?',
                'options' => [
                    ['text' => 'java.time.LocalDate', 'is_correct' => true],
                    ['text' => 'java.util.Date', 'is_correct' => false],
                    ['text' => 'java.sql.Timestamp', 'is_correct' => false],
                    ['text' => 'java.time.Instant', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which interface defines the method compareTo for natural ordering?',
                'options' => [
                    ['text' => 'Comparable', 'is_correct' => true],
                    ['text' => 'Comparator', 'is_correct' => false],
                    ['text' => 'Iterable', 'is_correct' => false],
                    ['text' => 'Iterator', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can a thread safely store data specific to its execution?',
                'options' => [
                    ['text' => 'Use ThreadLocal variables', 'is_correct' => true],
                    ['text' => 'Use volatile static fields', 'is_correct' => false],
                    ['text' => 'Use synchronized global arrays', 'is_correct' => false],
                    ['text' => 'Use AtomicInteger only', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the benefit of CopyOnWriteArrayList?',
                'options' => [
                    ['text' => 'Iterators never throw ConcurrentModificationException', 'is_correct' => true],
                    ['text' => 'Provides constant-time insertions', 'is_correct' => false],
                    ['text' => 'Uses lock-free writes', 'is_correct' => false],
                    ['text' => 'Preserves insertion order via tree nodes', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which java module descriptor keyword exports a package to other modules?',
                'options' => [
                    ['text' => 'exports', 'is_correct' => true],
                    ['text' => 'opens', 'is_correct' => false],
                    ['text' => 'requires', 'is_correct' => false],
                    ['text' => 'uses', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which CompletableFuture method combines two futures once both finish?',
                'options' => [
                    ['text' => 'thenCombine()', 'is_correct' => true],
                    ['text' => 'thenAccept()', 'is_correct' => false],
                    ['text' => 'applyToEither()', 'is_correct' => false],
                    ['text' => 'handleAsync()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What does the synchronized keyword on a method lock on?',
                'options' => [
                    ['text' => 'The instance for non-static methods, the class object for static methods', 'is_correct' => true],
                    ['text' => 'A new ReentrantLock per call', 'is_correct' => false],
                    ['text' => 'Only the current thread', 'is_correct' => false],
                    ['text' => 'An external monitor class', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which command compiles module-info.java with module path awareness?',
                'options' => [
                    ['text' => 'javac --module-path libs -d out src/module-info.java', 'is_correct' => true],
                    ['text' => 'javac -cp libs module-info.java', 'is_correct' => false],
                    ['text' => 'java --module src', 'is_correct' => false],
                    ['text' => 'jlink module-info.java', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which collector creates an immutable list in Java 16+?',
                'options' => [
                    ['text' => 'Collectors.toUnmodifiableList()', 'is_correct' => true],
                    ['text' => 'Collectors.toList()', 'is_correct' => false],
                    ['text' => 'Collectors.fixedList()', 'is_correct' => false],
                    ['text' => 'Collectors.readOnly()', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function javaHard(): array
    {
        return [
            [
                'text' => 'Which garbage collector targets low-latency workloads in Java 15+?',
                'options' => [
                    ['text' => 'ZGC (Z Garbage Collector)', 'is_correct' => true],
                    ['text' => 'Serial GC', 'is_correct' => false],
                    ['text' => 'Parallel GC', 'is_correct' => false],
                    ['text' => 'Epsilon GC', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What JVM argument enables class data sharing for faster startup?',
                'options' => [
                    ['text' => '-Xshare:on', 'is_correct' => true],
                    ['text' => '-XX:+UseStringDeduplication', 'is_correct' => false],
                    ['text' => '-XX:+UseCompressedOops', 'is_correct' => false],
                    ['text' => '-Xbatch', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which JDK feature isolates application dependencies through jlink-generated runtimes?',
                'options' => [
                    ['text' => 'Java Platform Module System (JPMS)', 'is_correct' => true],
                    ['text' => 'JNDI', 'is_correct' => false],
                    ['text' => 'JAXB', 'is_correct' => false],
                    ['text' => 'JCE', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you monitor thread contention without restarting an application?',
                'options' => [
                    ['text' => 'Use Java Flight Recorder / JDK Mission Control', 'is_correct' => true],
                    ['text' => 'Enable verbose:class flag', 'is_correct' => false],
                    ['text' => 'Attach jmap -dump', 'is_correct' => false],
                    ['text' => 'Run javadoc with -monitor', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which concurrency class supports lock-free, scalable accumulations of doubles?',
                'options' => [
                    ['text' => 'DoubleAdder', 'is_correct' => true],
                    ['text' => 'AtomicDouble', 'is_correct' => false],
                    ['text' => 'LongAccumulator', 'is_correct' => false],
                    ['text' => 'Semaphore', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the purpose of VarHandles introduced in Java 9?',
                'options' => [
                    ['text' => 'Provide typed, low-level access to variables with memory ordering semantics', 'is_correct' => true],
                    ['text' => 'Define var keyword semantics', 'is_correct' => false],
                    ['text' => 'Replace reflection entirely', 'is_correct' => false],
                    ['text' => 'Serialize lambdas automatically', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which command-line tool inspects live heap usage with minimal overhead?',
                'options' => [
                    ['text' => 'jcmd <pid> GC.heap_info', 'is_correct' => true],
                    ['text' => 'jar -tf', 'is_correct' => false],
                    ['text' => 'javap -heap', 'is_correct' => false],
                    ['text' => 'jconsole --heap', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What does the JVM option -XX:+UseStringDeduplication accomplish?',
                'options' => [
                    ['text' => 'Deduplicates identical string objects in the heap', 'is_correct' => true],
                    ['text' => 'Interns all strings at compile time', 'is_correct' => false],
                    ['text' => 'Disables string interning', 'is_correct' => false],
                    ['text' => 'Moves strings to off-heap storage', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which approach ensures safe publication of immutable objects without synchronization?',
                'options' => [
                    ['text' => 'Assign to a final field during construction', 'is_correct' => true],
                    ['text' => 'Use transient fields', 'is_correct' => false],
                    ['text' => 'Override finalize()', 'is_correct' => false],
                    ['text' => 'Mark object with @SafePublication', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you guarantee fairness with a ReentrantLock?',
                'options' => [
                    ['text' => 'Construct it with new ReentrantLock(true)', 'is_correct' => true],
                    ['text' => 'Mark methods synchronized', 'is_correct' => false],
                    ['text' => 'Use StampedLock', 'is_correct' => false],
                    ['text' => 'Call lockFair()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which GC log flag enables unified logging configuration?',
                'options' => [
                    ['text' => '-Xlog:gc*', 'is_correct' => true],
                    ['text' => '-XX:+PrintGCDetails', 'is_correct' => false],
                    ['text' => '-verbose:gc', 'is_correct' => false],
                    ['text' => '-XX:+TraceGC', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the recommended way to handle large message passing in Akka for Java?',
                'options' => [
                    ['text' => 'Use immutable messages and pass references to large data', 'is_correct' => true],
                    ['text' => 'Share mutable static state', 'is_correct' => false],
                    ['text' => 'Serialize using Java serialization always', 'is_correct' => false],
                    ['text' => 'Send ByteBuffers without pooling', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you ensure a GraalVM native image includes reflection metadata for Jackson?',
                'options' => [
                    ['text' => 'Provide reflection-config.json or use the tracing agent', 'is_correct' => true],
                    ['text' => 'Set -Dgraal.enableReflection=true', 'is_correct' => false],
                    ['text' => 'Compile with javac -parameters', 'is_correct' => false],
                    ['text' => 'Rename classes to start with Reflect', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which tool inspects bytecode and verifies invokedynamic call sites?',
                'options' => [
                    ['text' => 'javap -c -v', 'is_correct' => true],
                    ['text' => 'jstat -class', 'is_correct' => false],
                    ['text' => 'jdeps', 'is_correct' => false],
                    ['text' => 'jstack', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which data structure underpinned ConcurrentHashMap segments prior to Java 8?',
                'options' => [
                    ['text' => 'Stripe-locked hash tables', 'is_correct' => true],
                    ['text' => 'Skip lists', 'is_correct' => false],
                    ['text' => 'Splay trees', 'is_correct' => false],
                    ['text' => 'Treaps', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you minimize stop-the-world pauses when tuning G1 GC?',
                'options' => [
                    ['text' => 'Adjust -XX:MaxGCPauseMillis and -XX:G1HeapRegionSize', 'is_correct' => true],
                    ['text' => 'Disable concurrent marking', 'is_correct' => false],
                    ['text' => 'Use SerialOld collector', 'is_correct' => false],
                    ['text' => 'Force single-threaded GC', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What API allows structured concurrency style in Project Loom previews?',
                'options' => [
                    ['text' => 'StructuredTaskScope', 'is_correct' => true],
                    ['text' => 'ExecutorScope', 'is_correct' => false],
                    ['text' => 'FiberPool', 'is_correct' => false],
                    ['text' => 'ThreadGroup', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which annotation ensures a JPA entity uses optimistic locking?',
                'options' => [
                    ['text' => '@Version on a column', 'is_correct' => true],
                    ['text' => '@Lock(OPTIMISTIC_FORCE_INCREMENT)', 'is_correct' => false],
                    ['text' => '@ConcurrencySafe', 'is_correct' => false],
                    ['text' => '@Transactional', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you attach a Java agent at runtime to an already running JVM?',
                'options' => [
                    ['text' => 'Using VirtualMachine.attach and loadAgent()', 'is_correct' => true],
                    ['text' => 'Setting -javaagent on startup only', 'is_correct' => false],
                    ['text' => 'Running jlink with the agent', 'is_correct' => false],
                    ['text' => 'Placing the agent jar on the classpath', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the advantage of Project Panama’s Foreign Memory Access API?',
                'options' => [
                    ['text' => 'Provides safe, efficient interop with off-heap memory', 'is_correct' => true],
                    ['text' => 'Adds automatic garbage collection for native code', 'is_correct' => false],
                    ['text' => 'Eliminates JNI entirely without replacement', 'is_correct' => false],
                    ['text' => 'Compiles Java directly to WASM', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function dotnetEasy(): array
    {
        return [
            [
                'text' => 'Which CLI command scaffolds a new console application in .NET?',
                'options' => [
                    ['text' => 'dotnet new console', 'is_correct' => true],
                    ['text' => 'dotnet create app', 'is_correct' => false],
                    ['text' => 'dotnet scaffold console', 'is_correct' => false],
                    ['text' => 'dn console init', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What file extension identifies an MSBuild project file?',
                'options' => [
                    ['text' => '.csproj', 'is_correct' => true],
                    ['text' => '.projcs', 'is_correct' => false],
                    ['text' => '.sln', 'is_correct' => false],
                    ['text' => '.targets', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which keyword declares a namespace in C#?',
                'options' => [
                    ['text' => 'namespace', 'is_correct' => true],
                    ['text' => 'package', 'is_correct' => false],
                    ['text' => 'module', 'is_correct' => false],
                    ['text' => 'space', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which method writes text followed by a newline to the console?',
                'options' => [
                    ['text' => 'Console.WriteLine()', 'is_correct' => true],
                    ['text' => 'Console.Write()', 'is_correct' => false],
                    ['text' => 'Console.Print()', 'is_correct' => false],
                    ['text' => 'Console.Log()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which keyword enables implicitly typed local variables?',
                'options' => [
                    ['text' => 'var', 'is_correct' => true],
                    ['text' => 'auto', 'is_correct' => false],
                    ['text' => 'let', 'is_correct' => false],
                    ['text' => 'dynamic', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What syntax declares a nullable integer?',
                'options' => [
                    ['text' => 'int?', 'is_correct' => true],
                    ['text' => 'nullable<int>', 'is_correct' => false],
                    ['text' => 'int*', 'is_correct' => false],
                    ['text' => 'int nullable', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which collection type represents a growable strongly-typed list?',
                'options' => [
                    ['text' => 'List<T>', 'is_correct' => true],
                    ['text' => 'Array', 'is_correct' => false],
                    ['text' => 'Hashtable', 'is_correct' => false],
                    ['text' => 'Queue', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Where do static web assets live in an ASP.NET Core project?',
                'options' => [
                    ['text' => 'wwwroot/', 'is_correct' => true],
                    ['text' => 'public/', 'is_correct' => false],
                    ['text' => 'content/', 'is_correct' => false],
                    ['text' => 'assets/', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which file holds default configuration values for ASP.NET Core apps?',
                'options' => [
                    ['text' => 'appsettings.json', 'is_correct' => true],
                    ['text' => 'config.json', 'is_correct' => false],
                    ['text' => 'settings.yaml', 'is_correct' => false],
                    ['text' => 'web.config', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What command restores NuGet packages defined by a solution?',
                'options' => [
                    ['text' => 'dotnet restore', 'is_correct' => true],
                    ['text' => 'dotnet install', 'is_correct' => false],
                    ['text' => 'nuget get', 'is_correct' => false],
                    ['text' => 'msbuild /restoreonly', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which minimal API helper maps a GET endpoint?',
                'options' => [
                    ['text' => 'app.MapGet()', 'is_correct' => true],
                    ['text' => 'app.Get()', 'is_correct' => false],
                    ['text' => 'endpoints.MapHttp()', 'is_correct' => false],
                    ['text' => 'app.MapRoute()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you add services to the dependency injection container?',
                'options' => [
                    ['text' => 'builder.Services.Add...', 'is_correct' => true],
                    ['text' => 'new ServiceCollection()', 'is_correct' => false],
                    ['text' => 'Startup.Configure()', 'is_correct' => false],
                    ['text' => 'Program.Main() return value', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the default ASP.NET Core logging provider in development?',
                'options' => [
                    ['text' => 'Console logger', 'is_correct' => true],
                    ['text' => 'Seq logger', 'is_correct' => false],
                    ['text' => 'EventSource logger', 'is_correct' => false],
                    ['text' => 'Azure Monitor logger', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which CLI command runs the current project?',
                'options' => [
                    ['text' => 'dotnet run', 'is_correct' => true],
                    ['text' => 'dotnet exec', 'is_correct' => false],
                    ['text' => 'dotnet start', 'is_correct' => false],
                    ['text' => 'dotnet play', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Where do Razor view files typically reside?',
                'options' => [
                    ['text' => 'Pages/ or Views/', 'is_correct' => true],
                    ['text' => 'Templates/', 'is_correct' => false],
                    ['text' => 'Markup/', 'is_correct' => false],
                    ['text' => 'Resources/Views', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which keyword defines a method as asynchronous?',
                'options' => [
                    ['text' => 'async', 'is_correct' => true],
                    ['text' => 'await', 'is_correct' => false],
                    ['text' => 'future', 'is_correct' => false],
                    ['text' => 'task', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What return type should an async method without a value typically use?',
                'options' => [
                    ['text' => 'Task', 'is_correct' => true],
                    ['text' => 'void', 'is_correct' => false],
                    ['text' => 'Future', 'is_correct' => false],
                    ['text' => 'Promise', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which configuration provider reads environment variables?',
                'options' => [
                    ['text' => 'AddEnvironmentVariables()', 'is_correct' => true],
                    ['text' => 'AddEnv()', 'is_correct' => false],
                    ['text' => 'UseEnv()', 'is_correct' => false],
                    ['text' => 'AddVariables()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'In C#, arrays are indexed starting at which value?',
                'options' => [
                    ['text' => '0', 'is_correct' => true],
                    ['text' => '1', 'is_correct' => false],
                    ['text' => '-1', 'is_correct' => false],
                    ['text' => 'Depends on runtime', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What does DTO stand for in .NET applications?',
                'options' => [
                    ['text' => 'Data Transfer Object', 'is_correct' => true],
                    ['text' => 'Dynamic Type Operator', 'is_correct' => false],
                    ['text' => 'Distributed Task Option', 'is_correct' => false],
                    ['text' => 'Document Template Output', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function dotnetMedium(): array
    {
        return [
            [
                'text' => 'What is the order of middleware execution in ASP.NET Core?',
                'options' => [
                    ['text' => 'In registration order; responses travel backward', 'is_correct' => true],
                    ['text' => 'Random order chosen by host', 'is_correct' => false],
                    ['text' => 'Alphabetical by class name', 'is_correct' => false],
                    ['text' => 'Based on DI lifetimes', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which service lifetime creates a new instance per HTTP request?',
                'options' => [
                    ['text' => 'Scoped', 'is_correct' => true],
                    ['text' => 'Singleton', 'is_correct' => false],
                    ['text' => 'Transient', 'is_correct' => false],
                    ['text' => 'Pooled', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What method configures the pipeline when using minimal hosting?',
                'options' => [
                    ['text' => 'Configure the WebApplication returned by builder.Build()', 'is_correct' => true],
                    ['text' => 'Startup.ConfigureServices()', 'is_correct' => false],
                    ['text' => 'Program.Main() return value', 'is_correct' => false],
                    ['text' => 'HostBuilder.CreateDefault()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which interface allows implementing custom model binding?',
                'options' => [
                    ['text' => 'IModelBinder', 'is_correct' => true],
                    ['text' => 'IBinderProvider', 'is_correct' => false],
                    ['text' => 'IInputFormatter', 'is_correct' => false],
                    ['text' => 'IValueConverter', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you enable configuration reload on file changes?',
                'options' => [
                    ['text' => 'Pass reloadOnChange: true when adding JSON configuration', 'is_correct' => true],
                    ['text' => 'Set ASPNETCORE_ENVIRONMENT=Reloading', 'is_correct' => false],
                    ['text' => 'Call IConfiguration.Reload() each request', 'is_correct' => false],
                    ['text' => 'Restart the application', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which EF Core command creates a new migration?',
                'options' => [
                    ['text' => 'dotnet ef migrations add', 'is_correct' => true],
                    ['text' => 'dotnet ef add migration', 'is_correct' => false],
                    ['text' => 'dotnet ef create', 'is_correct' => false],
                    ['text' => 'dotnet ef scaffold', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What does UseEndpoints do in the endpoint routing system?',
                'options' => [
                    ['text' => 'Executes route matching and dispatches to handlers', 'is_correct' => true],
                    ['text' => 'Registers middleware for static files', 'is_correct' => false],
                    ['text' => 'Configures logging providers', 'is_correct' => false],
                    ['text' => 'Adds authentication handlers', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which abstraction allows running background tasks outside request scope?',
                'options' => [
                    ['text' => 'IHostedService', 'is_correct' => true],
                    ['text' => 'IMiddlewareService', 'is_correct' => false],
                    ['text' => 'IRequestExecutor', 'is_correct' => false],
                    ['text' => 'IEndpointRunner', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you expose health check endpoints?',
                'options' => [
                    ['text' => 'app.MapHealthChecks("/health")', 'is_correct' => true],
                    ['text' => 'app.UseHealth()', 'is_correct' => false],
                    ['text' => 'builder.Services.UseHealthChecks()', 'is_correct' => false],
                    ['text' => 'AddHealthMiddleware()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What attribute enforces HTTPS on a controller or minimal endpoint?',
                'options' => [
                    ['text' => '[RequireHttps]', 'is_correct' => true],
                    ['text' => '[AuthorizeHttps]', 'is_correct' => false],
                    ['text' => '[Secure]', 'is_correct' => false],
                    ['text' => '[EnforceTls]', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which serializer is used by default in ASP.NET Core minimal APIs?',
                'options' => [
                    ['text' => 'System.Text.Json', 'is_correct' => true],
                    ['text' => 'Newtonsoft.Json', 'is_correct' => false],
                    ['text' => 'YamlDotNet', 'is_correct' => false],
                    ['text' => 'BinaryFormatter', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you bind configuration to strongly typed settings?',
                'options' => [
                    ['text' => 'builder.Services.Configure<T>(config)', 'is_correct' => true],
                    ['text' => 'config.Bind(settings)', 'is_correct' => false],
                    ['text' => 'settings = new T()', 'is_correct' => false],
                    ['text' => 'AddSingleton(settings)', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which feature enables server-side Blazor components to stream updates over SignalR?',
                'options' => [
                    ['text' => 'Circuit', 'is_correct' => true],
                    ['text' => 'Channel', 'is_correct' => false],
                    ['text' => 'HubContext', 'is_correct' => false],
                    ['text' => 'Dispatcher', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What method configures request body size limits in Kestrel?',
                'options' => [
                    ['text' => 'builder.WebHost.ConfigureKestrel(o => o.Limits.MaxRequestBodySize = ...)', 'is_correct' => true],
                    ['text' => 'app.UseKestrelLimit()', 'is_correct' => false],
                    ['text' => 'services.AddKestrelLimit()', 'is_correct' => false],
                    ['text' => 'SetKestrelLimit()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which interface allows custom authorization logic per request?',
                'options' => [
                    ['text' => 'IAuthorizationHandler', 'is_correct' => true],
                    ['text' => 'IAuthorizeMiddleware', 'is_correct' => false],
                    ['text' => 'IAuthorizationResolver', 'is_correct' => false],
                    ['text' => 'IRoleProvider', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you register an EF Core DbContext with a SQL Server connection string?',
                'options' => [
                    ['text' => 'builder.Services.AddDbContext<AppDbContext>(o => o.UseSqlServer(conn))', 'is_correct' => true],
                    ['text' => 'new AppDbContext(conn)', 'is_correct' => false],
                    ['text' => 'services.AddScoped(conn)', 'is_correct' => false],
                    ['text' => 'app.UseDbContext<AppDbContext>()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which attribute maps a minimal API handler parameter from the route?',
                'options' => [
                    ['text' => '[FromRoute]', 'is_correct' => true],
                    ['text' => '[RouteParam]', 'is_correct' => false],
                    ['text' => '[BindRoute]', 'is_correct' => false],
                    ['text' => '[RouteValue]', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What is the purpose of AddCors in ASP.NET Core?',
                'options' => [
                    ['text' => 'Register Cross-Origin Resource Sharing policies', 'is_correct' => true],
                    ['text' => 'Enable response compression', 'is_correct' => false],
                    ['text' => 'Configure authentication cookies', 'is_correct' => false],
                    ['text' => 'Register output caching', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which type represents asynchronous streams in C# 8+?',
                'options' => [
                    ['text' => 'IAsyncEnumerable<T>', 'is_correct' => true],
                    ['text' => 'Task<IEnumerable<T>>', 'is_correct' => false],
                    ['text' => 'IQueryable<T>', 'is_correct' => false],
                    ['text' => 'IObserver<T>', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you add Swagger/OpenAPI support quickly?',
                'options' => [
                    ['text' => 'builder.Services.AddEndpointsApiExplorer(); builder.Services.AddSwaggerGen();', 'is_correct' => true],
                    ['text' => 'app.UseSwaggerOnly();', 'is_correct' => false],
                    ['text' => 'AddOpenApi() in Program.cs', 'is_correct' => false],
                    ['text' => 'Install-Swagger', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function dotnetHard(): array
    {
        return [
            [
                'text' => 'Which type enables stack-only representation of contiguous memory without allocations?',
                'options' => [
                    ['text' => 'Span<T>', 'is_correct' => true],
                    ['text' => 'MemoryStream', 'is_correct' => false],
                    ['text' => 'ArraySegment<T>', 'is_correct' => false],
                    ['text' => 'BufferBlock<T>', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you build a high-throughput producer/consumer channel without blocking threads?',
                'options' => [
                    ['text' => 'Use System.Threading.Channels with bounded ChannelWriter/ChannelReader', 'is_correct' => true],
                    ['text' => 'Use ConcurrentQueue with Thread.Sleep loops', 'is_correct' => false],
                    ['text' => 'Use BackgroundService and Task.Delay', 'is_correct' => false],
                    ['text' => 'Use HttpClientFactory', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which API allows zero-copy parsing of UTF-8 JSON in .NET 6+?',
                'options' => [
                    ['text' => 'System.Text.Json.Utf8JsonReader', 'is_correct' => true],
                    ['text' => 'Newtonsoft.Json.JsonTextReader', 'is_correct' => false],
                    ['text' => 'JsonSerializer.Deserialize', 'is_correct' => false],
                    ['text' => 'JsonDocument.Parse', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What feature allows generating serialization code at compile time?',
                'options' => [
                    ['text' => 'Source generators', 'is_correct' => true],
                    ['text' => 'Reflection emit', 'is_correct' => false],
                    ['text' => 'Expression trees', 'is_correct' => false],
                    ['text' => 'IL weaving with Fody', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which Kestrel option enables HTTP/3 with TLS in .NET 7?',
                'options' => [
                    ['text' => 'options.Listen(IPAddress.Any, 5001, l => l.Protocols = HttpProtocols.Http3)', 'is_correct' => true],
                    ['text' => 'EnableHttp3(true)', 'is_correct' => false],
                    ['text' => 'UseQuic()', 'is_correct' => false],
                    ['text' => 'app.UseHttp3()', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you detect EF Core concurrency conflicts?',
                'options' => [
                    ['text' => 'Catch DbUpdateConcurrencyException and refresh entries', 'is_correct' => true],
                    ['text' => 'Enable LazyLoading proxies', 'is_correct' => false],
                    ['text' => 'Turn off tracking', 'is_correct' => false],
                    ['text' => 'Disable change detection', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which analyzer warns when blocking calls occur in async methods?',
                'options' => [
                    ['text' => 'CA2007 / ConfigureAwait analyzers', 'is_correct' => true],
                    ['text' => 'CA1001', 'is_correct' => false],
                    ['text' => 'CA2100', 'is_correct' => false],
                    ['text' => 'CA9999', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What construct allows building high-performance pipelines for buffers?',
                'options' => [
                    ['text' => 'System.IO.Pipelines', 'is_correct' => true],
                    ['text' => 'System.IO.Stream', 'is_correct' => false],
                    ['text' => 'System.Buffers.Reader', 'is_correct' => false],
                    ['text' => 'System.Threading.Tasks.Dataflow', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you implement custom load balancing for outgoing HTTP calls?',
                'options' => [
                    ['text' => 'Provide a custom HttpMessageHandler via HttpClientFactory', 'is_correct' => true],
                    ['text' => 'Override IHttpClientFactory', 'is_correct' => false],
                    ['text' => 'Modify HttpClient.DefaultRequestHeaders', 'is_correct' => false],
                    ['text' => 'Use HttpClient.SendAsync synchronously', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which interface do gRPC interceptors implement on the server side?',
                'options' => [
                    ['text' => 'Grpc.Core.Interceptors.Interceptor', 'is_correct' => true],
                    ['text' => 'IMiddleware', 'is_correct' => false],
                    ['text' => 'IHostedService', 'is_correct' => false],
                    ['text' => 'IHubFilter', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which type models immutable memory owned by managed objects but accessible after copy?',
                'options' => [
                    ['text' => 'ReadOnlyMemory<T>', 'is_correct' => true],
                    ['text' => 'Memory<T>', 'is_correct' => false],
                    ['text' => 'ArraySegment<T>', 'is_correct' => false],
                    ['text' => 'PinnedObject<T>', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you profile allocation hot spots in ASP.NET Core?',
                'options' => [
                    ['text' => 'Use dotnet-trace or dotnet-counters with allocations provider', 'is_correct' => true],
                    ['text' => 'Enable detailed errors', 'is_correct' => false],
                    ['text' => 'Set GCServer to false', 'is_correct' => false],
                    ['text' => 'Inspect IIS logs', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which mechanism exposes strongly typed configuration via generated source?',
                'options' => [
                    ['text' => 'Microsoft.Extensions.Options.Generator', 'is_correct' => true],
                    ['text' => 'dotnet user-secrets', 'is_correct' => false],
                    ['text' => 'Minimal API parameter binding', 'is_correct' => false],
                    ['text' => 'Enable trimming', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What strategy reduces allocations when serializing high-frequency messages with System.Text.Json?',
                'options' => [
                    ['text' => 'Reuse Utf8JsonWriter with IBufferWriter<byte>', 'is_correct' => true],
                    ['text' => 'Call JsonSerializer.Serialize every time', 'is_correct' => false],
                    ['text' => 'Switch to BinaryFormatter', 'is_correct' => false],
                    ['text' => 'Disable pooling', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you stream files efficiently from disk to HTTP responses?',
                'options' => [
                    ['text' => 'Return Results.Stream(async s => await source.CopyToAsync(s))', 'is_correct' => true],
                    ['text' => 'Read entire file into memory first', 'is_correct' => false],
                    ['text' => 'Use File.ReadAllBytes', 'is_correct' => false],
                    ['text' => 'Use synchronous FileStream.Read', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which attribute configures JSON polymorphic serialization in .NET 7?',
                'options' => [
                    ['text' => 'JsonDerivedType', 'is_correct' => true],
                    ['text' => 'KnownType', 'is_correct' => false],
                    ['text' => 'JsonSubType', 'is_correct' => false],
                    ['text' => 'DataContract', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'What mechanism lets you hook into the Hot Reload pipeline for custom tooling?',
                'options' => [
                    ['text' => 'Implement IHotReloadAgent via dotnet-watch extensibility', 'is_correct' => true],
                    ['text' => 'Modify Roslyn analyzers', 'is_correct' => false],
                    ['text' => 'Override MSBuild targets', 'is_correct' => false],
                    ['text' => 'Implement IMiddlewareFactory', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How can you pin managed memory safely during interop?',
                'options' => [
                    ['text' => 'Use fixed statements or GCHandle.Alloc(..., GCHandleType.Pinned)', 'is_correct' => true],
                    ['text' => 'Use stackalloc', 'is_correct' => false],
                    ['text' => 'Turn off GC', 'is_correct' => false],
                    ['text' => 'Use Marshal.PtrToStructure', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'Which feature provides compile-time trimming analysis for AOT publishing?',
                'options' => [
                    ['text' => 'ILLink with PublishTrimmed and RD.XML annotations', 'is_correct' => true],
                    ['text' => 'NGen', 'is_correct' => false],
                    ['text' => 'Edit-and-continue', 'is_correct' => false],
                    ['text' => 'NuGet packaging', 'is_correct' => false],
                ],
            ],
            [
                'text' => 'How do you configure structured logging across distributed services?',
                'options' => [
                    ['text' => 'Use Serilog/ELK with consistent enrichment like CorrelationId', 'is_correct' => true],
                    ['text' => 'Log raw strings only', 'is_correct' => false],
                    ['text' => 'Disable Activity.Current', 'is_correct' => false],
                    ['text' => 'Rely on Console.WriteLine exclusively', 'is_correct' => false],
                ],
            ],
        ];
    }
}
