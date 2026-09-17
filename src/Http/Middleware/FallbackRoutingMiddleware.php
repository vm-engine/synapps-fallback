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

        $fallback = $ttl > 0
            ? Cache::remember(
                "synfallback:slug:{$path}",
                $ttl,
                fn () => $this->lookup($path)
            )
            : $this->lookup($path);

        if (! $fallback) {
            abort(404);
        }

        $route = $request->route();
        $action = $route->getAction();

        $handlerType = $fallback['handler_type'];
        $handler = $fallback['handler'];
        $params = $fallback['params'];

        if ($handlerType === 'view') {
            /** @var view-string $handler */
            $action['uses'] = fn () => view($handler, $params);
        } elseif ($handlerType === 'livewire') {
            // Mirror how Route::livewire() works: delegate to LivewirePageController
            // and store the component name/alias in livewire_component.
            // Append @__invoke so Str::parseCallback() resolves the method correctly
            // (Route::get() does this automatically via RouteAction::makeInvokable()).
            $action['uses'] = LivewirePageController::class.'@__invoke';
            $action['controller'] = LivewirePageController::class.'@__invoke';
            $action['livewire_component'] = $handler;
        } else {
            // 'controller' — invokable class or 'Class@method' string
            $action['uses'] = $handler;
            $action['controller'] = $handler;
        }

        $route->setAction($action);

        foreach ($params as $key => $value) {
            $route->setParameter($key, $value);
        }

        return $next($request);
    }

    /**
     * @return array{handler_type: string, handler: string, params: array<string, mixed>}|null
     */
    private function lookup(string $path): ?array
    {
        $fallback = FallbackRoute::where('slug', $path)->where('is_active', true)->first();

        if (! $fallback) {
            return null;
        }

        return [
            'handler_type' => $fallback->handler_type,
            'handler' => $fallback->handler,
            'params' => $fallback->params ?? [],
        ];
    }
}
