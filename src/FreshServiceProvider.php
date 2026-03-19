<?php

namespace Ht3aa\Fresh;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Ht3aa\Fresh\Commands\FreshCommand;

class FreshServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('fresh')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigration('create_fresh_table')
            ->hasCommand(FreshCommand::class);
    }
}
