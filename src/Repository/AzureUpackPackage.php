<?php

namespace Schivei\AzureArtifacts\Repository;

use Composer\Package\CompletePackage;
use Composer\Package\Version\VersionParser;

class AzureUpackPackage
{
    public static function create($name, $prettyVersion, $feedConfig)
    {
        $parser = new VersionParser();
        $normalized = $parser->normalize($prettyVersion);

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
