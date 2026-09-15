<div x-data="{ pageName: 'Fallback Routes', isHome: false, drawerOpen: false }">
    @include('synapps::components.layouts.partials.loader')
    @include('synapps::components.layouts.partials.breadcrumbs')

    <!-- Confirmation Dialog -->
    <x-synapse-confirm-dialog />

    <div class="space-y-5 sm:space-y-6">

        <div class="dark:bg-white/3 rounded-2xl border border-gray-200 bg-white dark:border-gray-800">

            <div class="flex justify-between">
                <div class="px-5 py-4 sm:px-6 sm:py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        {{ __('fallback::labels.fallback_routes') }}
                    </h3>
                </div>
                <div class="my-auto flex gap-3 px-5">
                    @canAccess('fallback.routes.create')
                    <div>
                        <a
                            class="btn primary"
                            href="{{ backend_route('fallback.form') }}"
                            wire:navigate
                        >
                            <span class="fa-solid fa-plus"></span>
                            {{ __('fallback::labels.add_route') }}
                        </a>
                    </div>
                    @endcanAccess
                    <div class="input-group">
                        <button
                            class="input-group-item right btn"
                            type="button"
                            title="{{ __('fallback::labels.advanced_filter') }}"
                            @click="drawerOpen = true"
                        ><span class="fa-solid fa-filter"></span></button>
                        <input
                            class="form-input p-2"
                            id="q"
                            name="q"
                            type="text"
                            placeholder="{{ __('fallback::labels.search_placeholder') }}"
                            wire:model.live.debounce="q"
                        >
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 dark:border-gray-800">
                <div class="max-w-full overflow-x-auto">
                    <table
                        class="datatable min-w-full"
                        width="100%"
                        cellspacing="0"
                    >
                        <thead>
                            <tr>
                                <th>
                                    <p>{{ __('fallback::labels.no') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('fallback::labels.slug') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('fallback::labels.handler') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('fallback::labels.handler_type') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('fallback::labels.module') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('fallback::labels.status') }}</p>
                                </th>
                                <th>
                                    <p>{{ __('fallback::labels.actions') }}</p>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach ($this->routeList as $route)
                                <tr wire:key="route-{{ $route->id }}">
                                    <td>
                                        <p>{{ ($this->routeList->currentPage() - 1) * $limit + $i }}</p>
                                    </td>
                                    <td>
                                        <p class="font-mono text-sm">{{ $route->slug }}</p>
                                    </td>
                                    <td>
                                        <p
                                            class="max-w-xs truncate font-mono text-sm"
                                            title="{{ $route->handler }}"
                                        >
                                            {{ $route->handler }}
                                        </p>
                                    </td>
                                    <td>
                                        <span
                                            class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                                        >
                                            {{ $route->handler_type }}
                                        </span>
                                    </td>
                                    <td>
                                        <p>{{ $route->module }}</p>
                                    </td>
                                    <td>
                                        @canAccess('fallback.routes.update')
                                        <button
                                            class="inline-flex cursor-pointer items-center rounded-full px-2.5 py-0.5 text-xs font-medium transition-colors {{ $route->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-300' }}"
                                            type="button"
                                            wire:click="toggleActive({{ $route->id }})"
                                            title="{{ __('fallback::labels.toggle_status') }}"
                                        >
                                            <span
                                                class="fa-solid {{ $route->is_active ? 'fa-check' : 'fa-xmark' }} mr-1"
                                            ></span>
                                            {{ $route->is_active ? __('fallback::labels.active') : __('fallback::labels.inactive') }}
                                        </button>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $route->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300' }}"
                                        >
                                            {{ $route->is_active ? __('fallback::labels.active') : __('fallback::labels.inactive') }}
                                        </span>
                                        @endcanAccess
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            @canAccess('fallback.routes.update')
                                            <a
                                                class="btn-icon warning has-tooltip group"
                                                href="{{ backend_route('fallback.form', ['id' => $route->id]) }}"
                                                wire:navigate
                                            >
                                                <span class="fa-solid fa-edit"></span>
                                                <span class="tooltip">{{ __('fallback::labels.edit') }}</span>
                                            </a>
                                            @endcanAccess
                                            @canAccess('fallback.routes.delete')
                                            <button
                                                class="btn-icon danger has-tooltip group"
                                                type="button"
                                                wire:click="$dispatch('confirm-dialog', {
                                                    title: '{{ __('fallback::labels.delete_route_title') }}',
                                                    message: '{{ __('fallback::labels.delete_route_message', ['slug' => addslashes($route->slug)]) }}',
                                                    confirmText: '{{ __('fallback::labels.yes_delete') }}',
                                                    cancelText: '{{ __('fallback::labels.cancel') }}',
                                                    confirmColor: 'danger',
                                                    icon: 'fa-solid fa-trash',
                                                    wireMethod: 'delete',
                                                    wireParams: ['{{ $route->delete_token }}'],
                                                    wireComponent: '{{ $this->getId() }}'
                                                })"
                                            >
                                                <span class="fa-solid fa-trash"></span>
                                                <span class="tooltip">{{ __('fallback::labels.delete') }}</span>
                                            </button>
                                            @endcanAccess
                                        </div>
                                    </td>
                                </tr>
                                @php $i++; @endphp
                            @endforeach
                            @if ($this->routeList->isEmpty())
                                <tr>
                                    <td
                                        colspan="7"
                                        class="py-8 text-center text-gray-400 dark:text-gray-600"
                                    >
                                        {{ __('fallback::labels.no_routes') }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex gap-2 p-3">
                <div class="flex-none p-1">
                    <select
                        class="shadow-theme-sm rounded-sm p-1"
                        id="limit"
                        name="limit"
                        wire:model.live="limit"
                    >
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div class="pagination-container flex-1 grow">
                    {{ $this->routeList->links() }}
                </div>
            </div>
        </div>
    </div>

    @php
        $advanceTitle = '<span class="fa-solid fa-filter mr-2"></span>' . __('fallback::labels.advanced_filter');
    @endphp
    <x-synapse-drawer :title="$advanceTitle">
        <div class="space-y-6">
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('fallback::labels.module') }}
                </label>
                <x-synapse-adv-select
                    wire-model="filterModule"
                    :live="true"
                    :options="array_merge(
                        [['value' => '', 'label' => '-- ' . __('fallback::labels.all') . ' --']],
                        $this->modules,
                    )"
                />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('fallback::labels.status') }}
                </label>
                <x-synapse-adv-select
                    wire-model="filterActive"
                    :live="true"
                    :options="[
                        ['value' => '', 'label' => '-- ' . __('fallback::labels.all') . ' --'],
                        ['value' => '1', 'label' => __('fallback::labels.active')],
                        ['value' => '0', 'label' => __('fallback::labels.inactive')],
                    ]"
                />
            </div>
        </div>
    </x-synapse-drawer>
</div>
