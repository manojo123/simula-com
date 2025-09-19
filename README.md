# Laravel12x Base

### Local Environment Setup

1. Install Docker
2. **Optional** - Run this command if you just cloned the repo and does not have the vendor folder:

```
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs
```

3. `cp .env.example .env`
4. `docker-compose down -v`
5. `./vendor/bin/sail up -d`
6. `./vendor/bin/sail artisan key:generate` \_Generate the keys for the application
7. `./vendor/bin/sail artisan migrate:fresh --seed` _Wait for the sail up command to finish before running this command_
8. `./vendor/bin/sail npm i`
9. `./vendor/bin/sail npm run build` _You can run `dev` instead of `build` if you want real time updates in the template files._
10. **Optional** - Add `127.0.0.1 laravel.test` in hosts file

### Nouns/Resources

- **User**: A person who uses the application

### Packages

- **Laravel Telescope**: Laravel Telescope (https://github.com/laravel/telescope)
    - Access via `http://laravel.test/telescope`
    - Laravel Telescope makes a wonderful companion to your local Laravel development environment. Telescope provides insight into the requests coming into your application, exceptions, log entries, database queries, queued jobs, mail, notifications, cache operations, scheduled tasks, variable dumps, and more.
- **LogViewer**: Laravel LogViewer (https://github.com/ARCANEDEV/LogViewer)
    - Access via `https://log-viewer.opcodes.io/`
    - Forget scrolling through raw log files to find the errors or debug logs you're looking for.Forget about SSH'ing onto production server just to read the logs.
- **Laravel Debugbar**: Laravel Debugbar (https://github.com/barryvdh/laravel-debugbar)
    - This is a package to integrate PHP Debug Bar with Laravel. It includes a ServiceProvider to register the debugbar and attach it to the output. You can publish assets and configure it through Laravel. It bootstraps some Collectors to work with Laravel and implements a couple custom DataCollectors, specific for Laravel. It is configured to display Redirects and (jQuery) Ajax Requests. (Shown in a dropdown)
- **IdeHelper**: Generate docblock information for your Laravel classes. (https://github.com/barryvdh/laravel-ide-helper)
    - This package generates helper files that enable your IDE to provide accurate autocompletion. Generation is done based on the files in your project, so they are always up-to-date.
    - `./vendor/bin/sail ide-helper:generate`
    - `./vendor/bin/sail ide-helper:meta`
- **Socialite**: Laravel Socialite (https://github.com/laravel/socialite)
    - In addition to typical, form based authentication, Laravel also provides a simple, convenient way to authenticate with OAuth providers using Laravel Socialite. Socialite currently supports authentication via Facebook, X, LinkedIn, Google, GitHub, GitLab, Bitbucket, and Slack.
- **ActivityLog**: Laravel ActivityLog (https://github.com/spatie/laravel-activitylog)
    - The spatie/laravel-activitylog package provides easy to use functions to log the activities of the users of your app. It can also automatically log model events. All activity will be stored in the activity_log table.
- **Permission**: Laravel Permission (https://github.com/spatie/laravel-permission)
    - This package allows you to manage user permissions and roles in a database.
