<?php

namespace Schivei\AzureArtifacts\Repository;

use Composer\Package\CompletePackage;
use Composer\Package\Version\VersionParser;

class AzureUpackPackage
{
    public static function create($name, $prettyVersion, $feedConfig)
    {
        $parser = new VersionParser();
        try {
            $normalized = $parser->normalize($prettyVersion);
        } catch (\UnexpectedValueException $exception) {
            $normalized = '0.0.0-dev-' . substr(hash('sha256', $prettyVersion), 0, 12);
        }

        $package = new CompletePackage($name, $normalized, $prettyVersion);
        $package->setType('azure-universal-package');
        $package->setExtra(array(
            'azure-upack' => array(
                'organization' => $feedConfig->getOrganization(),
                'feed' => $feedConfig->getFeed(),
                'project' => $feedConfig->getProject(),
                'vendor' => $feedConfig->getVendor(),
                'upack-name' => substr(strrchr('/' . $name, '/'), 1),
                'upack-version' => $prettyVersion,
            ),
        ));
        $package->setDistType('az-artifacts-universal');
        $package->setDistUrl('az://artifacts/' . rawurlencode($feedConfig->getFeed()) . '/' . rawurlencode($name) . '/' . rawurlencode($prettyVersion));
        $package->setDistReference($prettyVersion);

        return $package;
    }
}
