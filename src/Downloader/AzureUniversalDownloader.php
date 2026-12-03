<?php

namespace Schivei\AzureArtifacts\Downloader;

use Composer\Downloader\DownloaderInterface;
use Composer\IO\IOInterface;
use Composer\Package\PackageInterface;
use Composer\Util\Filesystem;
use Schivei\AzureArtifacts\Azure\AzureArtifactsClient;
use Schivei\AzureArtifacts\Azure\AzureCli;
use Schivei\AzureArtifacts\ValueObject\FeedConfig;
use React\Promise\PromiseInterface;

class AzureUniversalDownloader implements DownloaderInterface
{
    private $io;
    private $filesystem;
    private $client;

    public function __construct(IOInterface $io, ?AzureCli $cli = null)
    {
        $this->io = $io;
        $this->filesystem = new Filesystem();
        $this->client = new AzureArtifactsClient($cli ?: new AzureCli($io));
    }

    public function getInstallationSource(): string
    {
        return 'dist';
    }

    public function download(PackageInterface $package, string $path, ?PackageInterface $prevPackage = null): PromiseInterface
    {
        $this->io->writeError('    Downloading <info>' . $package->getPrettyName() . '</info> (' . $package->getPrettyVersion() . ')');
        $extra = $package->getExtra();
        $metadata = isset($extra['azure-upack']) ? $extra['azure-upack'] : array();
        $feed = new FeedConfig(array(
            'organization' => $metadata['organization'],
            'feed' => $metadata['feed'],
            'project' => isset($metadata['project']) ? $metadata['project'] : null,
            'vendor' => isset($metadata['vendor']) ? $metadata['vendor'] : $package->getPrettyName(),
        ));

        $this->client->getCli()->validate();
        $temporary = dirname($path) . DIRECTORY_SEPARATOR . '.azure-upack-' . uniqid('', true);
        $this->filesystem->ensureDirectoryExists($temporary);

        try {
            $this->client->download($feed, $metadata['upack-name'], $metadata['upack-version'], $temporary);
            $this->replaceDirectory($temporary, $path);
            $this->mergeInternalAutoload($package, $path);
        } catch (\Exception $exception) {
            $this->filesystem->removeDirectory($temporary);
            throw $exception;
        }

        return \React\Promise\resolve(null);
    }

    public function prepare(string $type, PackageInterface $package, string $path, ?PackageInterface $prevPackage = null): PromiseInterface
    {
        return \React\Promise\resolve(null);
    }

    public function install(PackageInterface $package, string $path): PromiseInterface
    {
        return \React\Promise\resolve(null);
    }

    public function update(PackageInterface $initial, PackageInterface $target, string $path): PromiseInterface
    {
        $this->download($target, $path, $initial);
        return \React\Promise\resolve(null);
    }

    public function remove(PackageInterface $package, string $path): PromiseInterface
    {
        $this->filesystem->removeDirectory($path);
        return \React\Promise\resolve(null);
    }

    public function cleanup(string $type, PackageInterface $package, string $path, ?PackageInterface $prevPackage = null): PromiseInterface
    {
        return \React\Promise\resolve(null);
    }

    private function mergeInternalAutoload(PackageInterface $package, $path)
    {
        $composerFile = rtrim($path, '\\/') . DIRECTORY_SEPARATOR . 'composer.json';
        if (!is_file($composerFile)) {
            return;
        }

        $decoded = json_decode(file_get_contents($composerFile), true);
        if (!is_array($decoded)) {
            return;
        }

        $autoload = isset($decoded['autoload']) ? $decoded['autoload'] : array();
        if (isset($autoload['psr-4']) && is_array($autoload['psr-4'])) {
            $package->setAutoload(array('psr-4' => $autoload['psr-4']));
        } elseif (isset($autoload['psr-0']) && is_array($autoload['psr-0'])) {
            $package->setAutoload(array('psr-0' => $autoload['psr-0']));
        } elseif (isset($autoload['classmap']) && is_array($autoload['classmap'])) {
            $package->setAutoload(array('classmap' => $autoload['classmap']));
        } elseif (isset($autoload['files']) && is_array($autoload['files'])) {
            $package->setAutoload(array('files' => $autoload['files']));
        }
    }

    private function replaceDirectory($source, $target)
    {
        $parent = dirname($target);
        $this->filesystem->ensureDirectoryExists($parent);

        $backup = null;
        if (is_dir($target)) {
            $backup = $target . '.backup-' . uniqid('', true);
            $this->filesystem->rename($target, $backup);
        }

        try {
            $this->filesystem->rename($source, $target);
        } catch (\Exception $exception) {
            if ($backup !== null && is_dir($backup)) {
                $this->filesystem->rename($backup, $target);
            }
            throw $exception;
        }

        if ($backup !== null) {
            $this->filesystem->removeDirectory($backup);
        }
    }
}
