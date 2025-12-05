<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Add your Chart Card here, replacing the default "You're logged in!" message --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Display Chart Title --}}
                    <h3>{{ $chart->options['chart_title'] }}</h3>

                    {{-- Action 1: Render HTML (where the chart canvas appears) --}}
                    {!! $chart->renderHtml() !!}

                </div>
            </div>
        </div>
    </div>

    {{-- You need a specific slot for the JavaScript, typically named 'scripts' --}}
    <x-slot name="scripts">
        {{-- Action 2: Render JavaScript Library (only needed once per page) --}}
        {!! $chart->renderChartJsLibrary() !!}

        {{-- Action 3: Render JavaScript of Specific Chart (place after the library) --}}
        {!! $chart->renderJs() !!}
    </x-slot>
</x-app-layout>
