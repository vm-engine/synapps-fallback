<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use VmEngine\SynFallback\Facades\Fallback;
use VmEngine\Tenancy\Traits\TenantAware;

$tenancyHelpers = InstalledVersions::isInstalled('vm-engine/synapps-tenancy')
    ? InstalledVersions::getInstallPath('vm-engine/synapps-tenancy').'/tests/helpers.php'
    : null;

if ($tenancyHelpers === null || ! file_exists($tenancyHelpers) || ! trait_exists(TenantAware::class)) {
    test('tenancy is not installed')->skip('vm-engine/synapps-tenancy is not installed');

    return;
}

require_once $tenancyHelpers;

beforeEach(function (): void {
    setUpTenancy(dbMode: 3);
    $this->tenant = createMode3Tenant();
});

afterEach(fn () => cleanUpTenantDatabases());

it('keeps routes and their cache per owner', function (): void {
    config(['synapps.apps.multi_language' => false, 'synfallback.cache_ttl' => 60]);
    Fallback::register('about', 'home::welcome', 'cms', handlerType: 'view');

    $this->get('/about')->assertOk(); // warms the central cache

    actingInTenant($this->tenant, function (): void {
        expect(Fallback::exists('about'))->toBeFalse()
            ->and(Fallback::cacheKey('about'))->toBe('synfallback:t'.$this->tenant->id.':slug:about');
    });

    expect(Fallback::cacheKey('about'))->toBe('synfallback:slug:about');
});
