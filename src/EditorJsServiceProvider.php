<?php

namespace Akiraz2\EditorJs;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class EditorJsServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('editor-js')
            ->hasConfigFile();
    }
}
