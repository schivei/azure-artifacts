<?php

namespace Schivei\AzureArtifacts\ValueObject;

use InvalidArgumentException;

final class FeedConfig
{
    private $organization;
    private $feed;
    private $project;
    private $vendor;

    public function __construct(array $config)
    {
        foreach (array('organization', 'feed', 'vendor') as $key) {
            if (!isset($config[$key]) || !is_string($config[$key]) || trim($config[$key]) === '') {
                throw new InvalidArgumentException('Azure UPack repository requires "' . $key . '"');
            }
        }

        $this->organization = rtrim(trim($config['organization']), '/');
        $this->feed = trim($config['feed']);
        $this->project = isset($config['project']) && trim((string) $config['project']) !== ''
            ? trim((string) $config['project'])
            : null;
        $this->vendor = trim($config['vendor']);

        if (!preg_match('/^[A-Za-z0-9_.-]+$/', $this->feed)) {
            throw new InvalidArgumentException('Invalid Azure UPack feed name');
        }
        if (!preg_match('/^[A-Za-z0-9_.-]+$/', $this->vendor)) {
            throw new InvalidArgumentException('Invalid Azure UPack vendor name');
        }
    }

    public function getOrganization() { return $this->organization; }
    public function getFeed() { return $this->feed; }
    public function getProject() { return $this->project; }
    public function getVendor() { return $this->vendor; }
}
