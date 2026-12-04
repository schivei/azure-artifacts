<?php

namespace Schivei\AzureArtifacts\Tests\Unit\Azure;

use PHPUnit\Framework\TestCase;
use Schivei\AzureArtifacts\Azure\AzureArtifactsClient;
use Schivei\AzureArtifacts\Azure\AzureCli;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;

class AzureArtifactsClientTest extends TestCase
{
    public function testListPackagesUsesSeparateAzureRouteParameters()
    {
        $cli = $this->getMockBuilder(AzureCli::class)
            ->disableOriginalConstructor()
            ->onlyMethods(array('execute'))
            ->getMock();

        $cli->expects($this->once())
            ->method('execute')
            ->with($this->callback(function ($arguments) {
                return in_array('--route-parameters', $arguments, true)
                    && in_array('feedId=packages', $arguments, true);
            }))
            ->willReturn(json_encode(array('value' => array(
                array('id' => 'package-id', 'name' => 'package', 'protocolType' => 'UPack'),
            ))));

        $client = new AzureArtifactsClient($cli);
        $packages = $client->listPackages(new FeedConfig(array(
            'organization' => 'https://dev.azure.com/example',
            'feed' => 'packages',
            'vendor' => 'vendor',
        )));

        $this->assertCount(1, $packages);
    }

    public function testListVersionsUsesPackageIdRouteParameter()
    {
        $cli = $this->getMockBuilder(AzureCli::class)
            ->disableOriginalConstructor()
            ->onlyMethods(array('execute'))
            ->getMock();

        $cli->expects($this->once())
            ->method('execute')
            ->with($this->callback(function ($arguments) {
                return in_array('feedId=packages', $arguments, true)
                    && in_array('packageId=package-id', $arguments, true);
            }))
            ->willReturn(json_encode(array('versions' => array(
                array('version' => '2026.12.3-custom.1'),
            ))));

        $client = new AzureArtifactsClient($cli);
        $versions = $client->listVersions(
            new FeedConfig(array(
                'organization' => 'https://dev.azure.com/example',
                'feed' => 'packages',
                'vendor' => 'vendor',
            )),
            'package-id',
            'package'
        );

        $this->assertSame(array('2026.12.3-custom.1'), $versions);
    }
}
