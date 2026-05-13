<?php

namespace Api;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

final class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    private const int PROJECT_ROOT_LEVELS = 3;

    public function getProjectDir(): string
    {
        return $this->getRootDir() .  '/app';
    }

    public function getRootDir(): string
    {
        return dirname(__DIR__, self::PROJECT_ROOT_LEVELS);
    }

    public function getCacheDir(): string
    {
        if (isset($_SERVER['APP_CACHE_DIR'])) {
            return $_SERVER['APP_CACHE_DIR'] . '/' . $this->environment;
        }

        return $this->getRootDir() . '/var/cache' . $this->environment;
    }

    protected function getKernelParameters(): array
    {
        $params = parent::getKernelParameters();
        $params['kernel.root_dir'] = $this->getRootDir();

        return $params;
    }
}
