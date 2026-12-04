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

        foreach (self::normalizeFeedConfigs($composer->getPackage()->getExtra()) as $feedConfig) {
            $repositoryManager->addRepository(
                $repositoryManager->createRepository('azure-upack', $feedConfig)
            );
            $io->writeError(
                'Registered Azure UPack feed <info>' . $feedConfig['feed'] . '</info>'
                . (isset($feedConfig['project']) ? ' for project <info>' . $feedConfig['project'] . '</info>' : ''),
                true,
                IOInterface::VERBOSE
            );
        }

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

    public static function normalizeFeedConfigs(array $extra)
    {
        if (!isset($extra['azure-upack'])) {
            return array();
        }

        $configuredFeeds = $extra['azure-upack'];
        if (isset($configuredFeeds['organization']) || isset($configuredFeeds['feed'])) {
            $configuredFeeds = array($configuredFeeds);
        }

        $feeds = array();
        foreach ((array) $configuredFeeds as $feed) {
            if (!is_array($feed)) {
                continue;
            }

            $normalized = array();
            foreach (array('organization', 'feed', 'project', 'vendor') as $key) {
                if (array_key_exists($key, $feed)) {
                    $normalized[$key] = $feed[$key];
                }
            }

            if (isset($normalized['organization'], $normalized['feed'], $normalized['vendor'])) {
                $feeds[] = $normalized;
            }
        }

        return $feeds;
    }
}
