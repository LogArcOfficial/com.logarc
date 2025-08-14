@php
    $state = $getState();

    if (empty($state)) {
        return;
    }

    if (is_array($state) || is_object($state)) {
        $json = json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    } elseif (is_string($state) && json_decode($state) !== null) {
        $json = json_encode(json_decode($state), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    } else {
        $json = json_encode(['value' => $state], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    $highlightJson = function ($json) {
        $json = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');
        $json = preg_replace('/(&quot;.*?&quot;)(:)/', '<span class="text-blue-600">$1</span>$2', $json);
        $json = preg_replace('/(:\s?)&quot;(.*?)&quot;/', '$1<span class="text-green-600">"$2"</span>', $json);
        $json = preg_replace('/(:\s?)(\d+)/', '$1<span class="text-purple-600">$2</span>', $json);
        return $json;
    };
@endphp

<div
    x-data="{ open: false }"
    class="bg-gray-50 rounded-lg border border-gray-200 p-3"
>
    <button
        @click="open = !open"
        class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-gray-900"
    >
        <svg xmlns="http://www.w3.org/2000/svg"
             :class="{ 'rotate-90': open }"
             class="h-4 w-4 transform transition-transform"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5l7 7-7 7" />
        </svg>
        <span>View JSON</span>
    </button>

    <div x-show="open" x-transition class="mt-2">
        <pre class="text-xs overflow-x-auto font-mono bg-white border border-gray-200 rounded p-2 max-h-64">
<code>{!! $highlightJson($json) !!}</code>
        </pre>
    </div>
</div>
