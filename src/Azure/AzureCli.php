<?php

namespace Schivei\AzureArtifacts\Azure;

use Composer\IO\IOInterface;
use Composer\Util\ProcessExecutor;
use Schivei\AzureArtifacts\Exception\AzureCliException;

class AzureCli
{
    private $io;
    private $executor;

    public function __construct(IOInterface $io, ProcessExecutor $executor = null)
    {
        $this->io = $io;
        $this->executor = $executor ?: new ProcessExecutor($io);
    }

    public function execute(array $arguments, $cwd = null)
    {
        $command = 'az';
        foreach ($arguments as $argument) {
            $command .= ' ' . $this->executor->escape((string) $argument);
        }

        $output = '';
        $exitCode = $this->executor->execute($command, $output, $cwd);
        if ($exitCode !== 0) {
            throw new AzureCliException($this->formatFailure($arguments, $exitCode, $output));
        }

        return $output;
    }

    public function validate()
    {
        $output = '';
        $exitCode = $this->executor->execute('az --version', $output);
        if ($exitCode !== 0) {
            throw new AzureCliException('Azure CLI (az) was not found or could not execute. Install Azure CLI and ensure "az" is in PATH.');
        }

        $sessionOutput = '';
        $sessionCode = $this->executor->execute('az account show --output none', $sessionOutput);
        if ($sessionCode !== 0 && getenv('AZURE_DEVOPS_EXT_PAT') === false) {
            throw new AzureCliException('No Azure CLI session is active. Run "az login" or set AZURE_DEVOPS_EXT_PAT for CI/CD.');
        }
    }

    private function formatFailure(array $arguments, $exitCode, $output)
    {
        $operation = isset($arguments[0]) ? (string) $arguments[0] : 'unknown';
        $details = trim($output);
        if ($details === '') {
            $details = 'Azure CLI exited with code ' . $exitCode;
        }

        if (stripos($details, 'unauthorized') !== false || stripos($details, 'forbidden') !== false || stripos($details, 'authentication') !== false) {
            $details .= ' Verify Azure CLI authentication or AZURE_DEVOPS_EXT_PAT permissions.';
        }

        return 'Azure CLI failed while running "az ' . $operation . '": ' . $details;
    }
}
