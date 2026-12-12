<?php

namespace Mary\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Chart extends Component
{
    public string $uuid;

    public function __construct(
        public ?string $id = null,
    ) {
        $this->uuid = "mary" . md5(serialize($this)) . $id;
    }

    public function render(): View|Closure|string
    {
        return <<<'HTML'
                <div
                    wire:key="{{ $uuid }}"
                    x-data="{
                        settings: @entangle($attributes->wire('model')),
                        init() {
                            // Give Chart.js a copy of the config: it mutates
                            // the object it receives, and those mutations must
                            // not leak back into the entangled Livewire property.
                            new Chart($refs.chart, structuredClone(Alpine.raw(this.settings)));

                            this.$watch('settings', (value) => {
                                const chart = Chart.getChart($refs.chart);

                                if (! chart) {
                                    return;
                                }

                                const config = structuredClone(Alpine.raw(value));
                                chart.data = config.data;
                                chart.options = config.options ?? {};
                                chart.update();
                            });
                        },
                        destroy() {
                            Chart.getChart(this.$refs.chart)?.destroy();
                        }
                    }"

                    {{ $attributes->class(["relative"]) }}
                >
                    <canvas x-ref="chart"></canvas>
                </div>
            HTML;
    }
}
