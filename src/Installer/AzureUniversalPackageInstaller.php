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

    public function getInstallPath(PackageInterface $package)
    {
        $name = $package->getPrettyName();
        if (!preg_match('/^[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+$/', $name)) {
            throw new \InvalidArgumentException('Invalid Azure UPack package name: ' . $name);
        }
        return $this->getPackageBasePath($package);
    }
}
