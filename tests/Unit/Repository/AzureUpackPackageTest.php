<?php

namespace Schivei\AzureArtifacts\Tests\Unit\Repository;

use PHPUnit\Framework\TestCase;
use Schivei\AzureArtifacts\Repository\AzureUpackPackage;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;

class AzureUpackPackageTest extends TestCase
{
    public function testPackageMetadataAndType()
    {
        $feed = new FeedConfig(array('organization' => 'https://dev.azure.com/example', 'feed' => 'packages', 'vendor' => 'vendor'));
        $package = AzureUpackPackage::create('vendor/package', '2026.12.3-custom.1', $feed);

        $this->assertSame('vendor/package', $package->getPrettyName());
        $this->assertSame('azure-universal-package', $package->getType());
        $this->assertSame('2026.12.3-custom.1', $package->getDistReference());

        $extra = $package->getExtra();
        $this->assertSame('packages', $extra['azure-upack']['feed']);
        $this->assertNull($extra['azure-upack']['project']);
    }
}
