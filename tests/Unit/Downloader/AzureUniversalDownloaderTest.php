<?php

namespace Schivei\AzureArtifacts\Tests\Unit\Downloader;

use PHPUnit\Framework\TestCase;
use Schivei\AzureArtifacts\Downloader\AzureUniversalDownloader;

class AzureUniversalDownloaderTest extends TestCase
{
    public function testComposerDownloaderInterfaceSignaturesAreCompatible()
    {
        $interface = new \ReflectionClass('Composer\Downloader\DownloaderInterface');
        $implementation = new \ReflectionClass(AzureUniversalDownloader::class);

        foreach ($interface->getMethods() as $method) {
            $this->assertTrue($implementation->hasMethod($method->getName()));

            $implemented = $implementation->getMethod($method->getName());
            $this->assertSame($method->getNumberOfParameters(), $implemented->getNumberOfParameters());
            $this->assertSame(
                (string) $method->getReturnType(),
                (string) $implemented->getReturnType()
            );
        }
    }
}
