<?php

namespace Schivei\AzureArtifacts\Installer;

use Composer\Installer\LibraryInstaller;
use Composer\Package\PackageInterface;

class AzureUniversalPackageInstaller extends LibraryInstaller
{
    public function supports($packageType)
    {
        return $packageType === 'azure-universal-package';
    }

}
