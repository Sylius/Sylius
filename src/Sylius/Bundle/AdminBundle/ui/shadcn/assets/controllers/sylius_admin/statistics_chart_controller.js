/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { Controller } from '@hotwired/stimulus';
import ApexCharts from 'apexcharts';

/*
 * Sales chart of the dashboard, drawn with the shadcn chart tokens (--chart-1, --chart-2...).
 *
 * The values are re-rendered by the "sylius_admin:dashboard:statistics" live component;
 * the canvas target is "data-live-ignore", so the chart is redrawn by this controller only.
 */
export default class extends Controller {
    static targets = ['canvas'];

    static values = {
        intervals: Array,
        sales: Array,
        paidOrdersCount: Array,
        currency: String,
        salesLabel: { type: String, default: 'Sales' },
        paidOrdersLabel: { type: String, default: 'Paid orders' }
    };

    connect() {
        // Redraw on light/dark switch only: the theme switcher re-applies the same class on load (auto mode),
        // and a redraw in the middle of the first animation leaves the series flat.
        this.isDark = this.darkMode();
        this.themeObserver = new MutationObserver(() => {
            if (this.darkMode() !== this.isDark) {
                this.isDark = this.darkMode();
                this.render();
            }
        });
        this.themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        this.render();
    }

    disconnect() {
        this.themeObserver?.disconnect();
        this.chart?.destroy();
        this.chart = null;
    }

    // Live component re-render (period change) updates the values: redraw once per change set.
    intervalsValueChanged() { this.scheduleRender(); }
    salesValueChanged() { this.scheduleRender(); }
    paidOrdersCountValueChanged() { this.scheduleRender(); }

    scheduleRender() {
        if (!this.chart || this.renderScheduled) {
            return;
        }

        this.renderScheduled = true;
        queueMicrotask(() => {
            this.renderScheduled = false;
            this.render();
        });
    }

    render() {
        this.chart?.destroy();

        const muted = this.token('--muted-foreground');
        const border = this.token('--border');
        const currency = this.currencyValue;

        this.chart = new ApexCharts(this.canvasTarget, {
            chart: {
                type: 'area',
                height: 320,
                background: 'transparent',
                fontFamily: 'inherit',
                toolbar: { show: false },
                zoom: { enabled: false },
                animations: { speed: 300 }
            },
            theme: { mode: this.darkMode() ? 'dark' : 'light' },
            colors: [this.token('--chart-1'), this.token('--chart-2')],
            series: [
                { name: this.salesLabelValue, data: this.salesValue },
                { name: this.paidOrdersLabelValue, data: this.paidOrdersCountValue }
            ],
            stroke: { curve: 'smooth', width: 2 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0, stops: [0, 95] } },
            dataLabels: { enabled: false },
            markers: { size: 0, hover: { size: 4 } },
            legend: { position: 'top', horizontalAlign: 'left', labels: { colors: muted }, markers: { shape: 'circle' } },
            grid: { borderColor: border, strokeDashArray: 4, padding: { left: 8, right: 8 } },
            xaxis: {
                categories: this.intervalsValue,
                axisBorder: { show: false },
                axisTicks: { show: false },
                tickAmount: Math.min(this.intervalsValue.length - 1, 8),
                tickPlacement: 'on',
                labels: { rotate: 0, hideOverlappingLabels: true, style: { colors: muted } },
                tooltip: { enabled: false }
            },
            yaxis: [
                { labels: { style: { colors: muted }, formatter: (value) => `${currency}${Math.round(value)}` } },
                { opposite: true, labels: { style: { colors: muted }, formatter: (value) => Math.round(value) } }
            ],
            tooltip: { shared: true, intersect: false }
        });

        this.chart.render();
    }

    darkMode() {
        return document.documentElement.classList.contains('dark');
    }

    /** CSS custom property resolved to "rgb(...)": ApexCharts cannot shade oklch() colors. */
    token(name) {
        const probe = document.createElement('span');
        probe.style.color = `var(${name})`;
        probe.style.display = 'none';
        this.element.appendChild(probe);
        const color = getComputedStyle(probe).color;
        probe.remove();

        const context = document.createElement('canvas').getContext('2d');
        context.fillStyle = color;
        context.fillRect(0, 0, 1, 1);
        const [r, g, b] = context.getImageData(0, 0, 1, 1).data;

        return `rgb(${r}, ${g}, ${b})`;
    }
}
