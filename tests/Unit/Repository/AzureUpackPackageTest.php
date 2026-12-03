<?php

namespace Schivei\AzureArtifacts\Tests\Unit\Repository;

use PHPUnit\Framework\TestCase;
use Schivei\AzureArtifacts\Repository\AzureUpackPackage;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;

class AzureUpackPackageTest extends TestCase
{
    public function testPackageMetadataAndType()
    {
        $feed = new FeedConfig(array('organization' => 'https://dev.azure.com/example', 'feed' => 'packages', 'vendor' => 'edenred'));
        $package = AzureUpackPackage::create('edenred/document-generator', '2026.12.3-semanal.1', $feed);

        $this->assertSame('edenred/document-generator', $package->getPrettyName());
        $this->assertSame('azure-universal-package', $package->getType());
        $this->assertSame('2026.12.3-semanal.1', $package->getDistReference());

        $extra = $package->getExtra();
        $this->assertSame('packages', $extra['azure-upack']['feed']);
        $this->assertNull($extra['azure-upack']['project']);
    }
}
