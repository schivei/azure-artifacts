<?php

namespace Schivei\AzureArtifacts\Repository;

use Composer\Repository\ArrayRepository;
use Composer\IO\IOInterface;
use Composer\Util\HttpDownloader;
use Composer\EventDispatcher\EventDispatcher;
use Composer\Util\ProcessExecutor;
use Schivei\AzureArtifacts\Azure\AzureArtifactsClient;
use Schivei\AzureArtifacts\Azure\AzureCli;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;

class AzureUpackRepository extends ArrayRepository
{
    private $feed;
    private $client;
    private $initialized = false;
    private $io;

    public function __construct(array $config, IOInterface $io, $composerConfig, ?HttpDownloader $httpDownloader = null, ?EventDispatcher $eventDispatcher = null, ?ProcessExecutor $process = null)
    {
        parent::__construct(array());
        $this->io = $io;
        $this->feed = new FeedConfig($config);
        $this->client = new AzureArtifactsClient(new AzureCli($io, $process));
    }

    protected function initialize()
    {
        if ($this->initialized) {
            return;
        }
        $this->initialized = true;

        foreach ($this->client->listPackages($this->feed) as $remotePackage) {
            $upackName = $remotePackage['name'];
            $vendorPackage = $this->feed->getVendor() . '/' . $upackName;

            $versions = $this->client->listVersions($this->feed, $remotePackage['id'], $upackName);
            $validVersions = array();
            foreach ($versions as $prettyVersion) {
                $package = AzureUpackPackage::create($vendorPackage, $prettyVersion, $this->feed);
                $this->addPackage($package);
                $validVersions[] = $prettyVersion;
            }

            if (count($validVersions) > 0) {
                usort($validVersions, 'version_compare');
                $latest = end($validVersions);
                $devPackage = AzureUpackPackage::create($vendorPackage, 'dev-main', $this->feed);
                $extra = $devPackage->getExtra();
                $extra['azure-upack']['upack-version'] = $latest;
                $extra['azure-upack']['latest'] = true;
                $devPackage->setExtra($extra);
                $devPackage->setDistReference($latest);
                $this->addPackage($devPackage);
            }
        }

        $this->io->writeError(
            'Azure UPack feed <info>' . $this->feed->getFeed() . '</info> discovered <info>'
            . count($this->getPackages()) . '</info> Composer package entries',
            true,
            \Composer\IO\IOInterface::VERBOSE
        );
    }
}
