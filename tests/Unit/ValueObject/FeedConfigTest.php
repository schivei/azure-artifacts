<?php

namespace Schivei\AzureArtifacts\Tests\Unit\ValueObject;

use PHPUnit\Framework\TestCase;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;

class FeedConfigTest extends TestCase
{
    public function testProjectIsOptional()
    {
        $feed = new FeedConfig(array('organization' => 'https://dev.azure.com/example', 'feed' => 'packages', 'vendor' => 'edenred'));
        $this->assertNull($feed->getProject());
    }

    public function testProjectIsPreserved()
    {
        $feed = new FeedConfig(array('organization' => 'https://dev.azure.com/example', 'feed' => 'packages', 'project' => 'product', 'vendor' => 'edenred'));
        $this->assertSame('product', $feed->getProject());
    }

    public function testMissingOrganizationFails()
    {
        $this->expectException(\InvalidArgumentException::class);
        new FeedConfig(array('feed' => 'packages', 'vendor' => 'edenred'));
    }
}
