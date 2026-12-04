<?php

namespace Schivei\AzureArtifacts\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Schivei\AzureArtifacts\Plugin;

class PluginTest extends TestCase
{
    public function testSingleFeedExtraConfigurationIsNormalized()
    {
        $feeds = Plugin::normalizeFeedConfigs(array(
            'azure-upack' => array(
                'organization' => 'https://dev.azure.com/example',
                'feed' => 'packages',
                'vendor' => 'vendor',
                'project' => 'project',
            ),
        ));

        $this->assertCount(1, $feeds);
        $this->assertSame('packages', $feeds[0]['feed']);
        $this->assertSame('project', $feeds[0]['project']);
    }

    public function testMultipleFeedExtraConfigurationsAreNormalized()
    {
        $feeds = Plugin::normalizeFeedConfigs(array(
            'azure-upack' => array(
                array(
                    'organization' => 'https://dev.azure.com/example',
                    'feed' => 'organization-feed',
                    'vendor' => 'organization-vendor',
                ),
                array(
                    'organization' => 'https://dev.azure.com/example',
                    'feed' => 'project-feed',
                    'project' => 'project',
                    'vendor' => 'project-vendor',
                ),
            ),
        ));

        $this->assertCount(2, $feeds);
        $this->assertNull(isset($feeds[0]['project']) ? $feeds[0]['project'] : null);
        $this->assertSame('project', $feeds[1]['project']);
    }
}
