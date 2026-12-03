<?php

namespace Schivei\AzureArtifacts\Repository;

use Composer\IO\IOInterface;
use Composer\Repository\RepositoryInterface;
use Schivei\AzureArtifacts\Azure\AzureArtifactsClient;
use Schivei\AzureArtifacts\Azure\AzureCli;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;

class AzureUpackRepositoryFactory
{
    private $io;
    private $client;

    public function __construct(IOInterface $io, AzureCli $cli = null)
    {
        $this->io = $io;
        $this->client = new AzureArtifactsClient($cli ?: new AzureCli($io));
    }

    public function create(array $config)
    {
        $feed = new FeedConfig($config);
        $this->io->writeError('Using Azure UPack feed <info>' . $feed->getFeed() . '</info>', true, IOInterface::VERBOSE);
        return new AzureUpackRepository($feed, $this->client);
    }
}
