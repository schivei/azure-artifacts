<?php

namespace Schivei\AzureArtifacts;

use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Plugin\Capable;
use Composer\Plugin\PluginInterface;
use Composer\Util\ProcessExecutor;
use Schivei\AzureArtifacts\Azure\AzureCli;
use Schivei\AzureArtifacts\Downloader\AzureUniversalDownloader;
use Schivei\AzureArtifacts\Installer\AzureUniversalPackageInstaller;

class Plugin implements PluginInterface, Capable
{
    private $activated = false;

    public function activate(Composer $composer, IOInterface $io)
    {
        if ($this->activated) {
            return;
        }
        $this->activated = true;

        $process = $composer->getLoop()->getProcessExecutor();
        $cli = new AzureCli($io, $process instanceof ProcessExecutor ? $process : null);

        $repositoryManager = $composer->getRepositoryManager();
        $repositoryManager->setRepositoryClass('azure-upack', 'Schivei\\AzureArtifacts\\Repository\\AzureUpackRepository');

        $downloadManager = $composer->getDownloadManager();
        $downloadManager->setDownloader('az-artifacts-universal', new AzureUniversalDownloader($io, $cli));

        $composer->getInstallationManager()->addInstaller(
            new AzureUniversalPackageInstaller($io, $composer, 'azure-universal-package')
        );
    }

    public function deactivate(Composer $composer, IOInterface $io)
    {
    }

    public function uninstall(Composer $composer, IOInterface $io)
    {
    }

    public function getCapabilities()
    {
        return array();
    }
}
