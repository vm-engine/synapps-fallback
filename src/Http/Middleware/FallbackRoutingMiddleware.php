<?php

declare(strict_types=1);

namespace VmEngine\SynFallback\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Livewire\Mechanisms\HandleRouting\LivewirePageController;
use Symfony\Component\HttpFoundation\Response;
use VmEngine\SynFallback\Models\FallbackRoute;

class FallbackRoutingMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = ltrim($request->path(), '/');
        $ttl = config('synfallback.cache_ttl', 60);

        /** @var FallbackRoute|null $fallback */
        $fallback = $ttl > 0
            ? Cache::remember(
                "synfallback:slug:{$path}",
                $ttl,
                fn () => FallbackRoute::where('slug', $path)->where('is_active', true)->first()
            )
            : FallbackRoute::where('slug', $path)->where('is_active', true)->first();

        if (! $fallback) {
            abort(404);
        }

        $route = $request->route();
        $action = $route->getAction();

        if ($fallback->handler_type === 'view') {
            $handler = $fallback->handler;
            $params = $fallback->params ?? [];
            $action['uses'] = fn () => view($handler, $params);
        } elseif ($fallback->handler_type === 'livewire') {
            // Mirror how Route::livewire() works: delegate to LivewirePageController
            // and store the component name/alias in livewire_component.
            // Append @__invoke so Str::parseCallback() resolves the method correctly
            // (Route::get() does this automatically via RouteAction::makeInvokable()).
            $action['uses'] = LivewirePageController::class.'@__invoke';
            $action['controller'] = LivewirePageController::class.'@__invoke';
            $action['livewire_component'] = $fallback->handler;
        } else {
            // 'controller' — invokable class or 'Class@method' string
            $action['uses'] = $fallback->handler;
            $action['controller'] = $fallback->handler;
        }

        $route->setAction($action);

        foreach ($fallback->params ?? [] as $key => $value) {
            $route->setParameter($key, $value);
        }

        return $next($request);
    }
}
