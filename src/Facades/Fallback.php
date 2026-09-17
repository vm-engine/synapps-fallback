<?php

declare(strict_types=1);

namespace VmEngine\SynFallback\Facades;

use Illuminate\Support\Facades\Facade;
use VmEngine\SynFallback\FallbackService;
use VmEngine\SynFallback\Models\FallbackRoute;

/**
 * @method static FallbackRoute register(string $slug, string $handler, string $module, array<string, mixed> $params = [], string $handlerType = 'livewire')
 * @method static bool forget(string $slug)
 * @method static bool exists(string $slug)
 * @method static void registerMany(array<int, array{slug: string, handler: string, module: string, params?: array<string, mixed>, handler_type?: string}> $entries)
 * @method static void clearCache(string $slug)
 *
 * @see FallbackService
 */
class Fallback extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'synfallback';
    }
}
