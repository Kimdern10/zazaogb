{{-- Prints every switched-on plugin that belongs in this part of the page.
     A plugin with no settings still counts as on, and one broken plugin can never break the page. --}}
@foreach (\App\Support\PluginRegistry::all() as $pluginKey => $pluginDefinition)
    @if (isset($pluginDefinition['slots'][$pluginSlot]) && ($config = \App\Models\Plugin::active($pluginKey)) !== null)
        @php
            try {
                echo $__env->make($pluginDefinition['slots'][$pluginSlot], array_merge(\Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path', 'pluginError']), ['config' => $config]))->render();
            } catch (\Throwable $pluginError) {
                report($pluginError);
            }
        @endphp
    @endif
@endforeach
