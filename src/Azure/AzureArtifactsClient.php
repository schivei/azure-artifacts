<?php

namespace Schivei\AzureArtifacts\Azure;

use Schivei\AzureArtifacts\Exception\AzureArtifactsException;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;

class AzureArtifactsClient
{
    private $cli;

    public function __construct(AzureCli $cli)
    {
        $this->cli = $cli;
    }

    public function getCli()
    {
        return $this->cli;
    }

    public function listPackages(FeedConfig $feed)
    {
        $routeParameters = 'feedId=' . $feed->getFeed();
        if ($feed->getProject() !== null) {
            $routeParameters = 'project=' . $feed->getProject() . ',feedId=' . $feed->getFeed();
        }
        $arguments = array('devops', 'invoke', '--organization', $feed->getOrganization(), '--area', 'packaging', '--resource', 'FeedPackages', '--route-parameters', $routeParameters, '--api-version', '7.1', '--output', 'json');

        $json = $this->cli->execute($arguments);
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            throw new AzureArtifactsException('Azure Artifacts returned invalid JSON while listing packages.');
        }

        $rows = isset($decoded['value']) ? $decoded['value'] : $decoded;
        $packages = array();
        foreach ((array) $rows as $row) {
            $protocol = isset($row['protocolType']) ? $row['protocolType'] : (isset($row['protocol']) ? $row['protocol'] : null);
            if (strtoupper((string) $protocol) !== 'UPACK') {
                continue;
            }

            $id = isset($row['id']) ? $row['id'] : (isset($row['name']) ? $row['name'] : null);
            $name = isset($row['name']) ? $row['name'] : null;
            if ($id !== null && $name !== null) {
                $packages[] = array('id' => $id, 'name' => $name);
            }
        }
        return $packages;
    }

    public function listVersions(FeedConfig $feed, $packageId, $packageName)
    {
        $routeParameters = 'feedId=' . $feed->getFeed() . ',packageId=' . $packageId;
        if ($feed->getProject() !== null) {
            $routeParameters = 'project=' . $feed->getProject() . ',feedId=' . $feed->getFeed() . ',packageId=' . $packageId;
        }
        $arguments = array('devops', 'invoke', '--organization', $feed->getOrganization(), '--area', 'packaging', '--resource', 'PackageVersions', '--route-parameters', $routeParameters, '--api-version', '7.1', '--output', 'json');

        $json = $this->cli->execute($arguments);
        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            throw new AzureArtifactsException('Azure Artifacts returned invalid JSON while listing versions for ' . $packageName . '.');
        }

        $rows = isset($decoded['value']) ? $decoded['value'] : $decoded;
        $versions = array();
        foreach ((array) $rows as $row) {
            $version = is_array($row) && isset($row['version']) ? $row['version'] : (is_string($row) ? $row : null);
            if ($version !== null) {
                $versions[] = $version;
            }
        }
        return $versions;
    }

    public function download(FeedConfig $feed, $packageName, $version, $destination)
    {
        $arguments = array(
            'artifacts', 'universal', 'download',
            '--organization', $feed->getOrganization(),
            '--feed', $feed->getFeed(),
            '--name', $packageName,
            '--version', $version,
            '--path', $destination
        );
        if ($feed->getProject() !== null) {
            $arguments[] = '--project';
            $arguments[] = $feed->getProject();
        }
        $this->cli->execute($arguments);
    }
}
