document.addEventListener('DOMContentLoaded', () => {
    const svg = document.getElementById('revenueSvg');
    const xLabelsContainer = document.getElementById('chartXLabels');
    const tooltip = document.getElementById('chartTooltip');
    const toggleBtn = document.getElementById('periodToggleBtn');
    const chartTitle = document.getElementById('chartTitle');

    const statRevenue = document.getElementById('statRevenue');
    const statOrders = document.getElementById('statOrders');
    const statAvgOrder = document.getElementById('statAvgOrder');
    const statNewCustomers = document.getElementById('statNewCustomers');

    const datasets = {
        '7d': {
            btnText: '7 hari',
            title: 'Revenue Mingguan',
            kpi: {
                revenue: 'Rp50.000.000',
                orders: '320',
                avg: 'Rp156.000',
                customers: '48',
            },
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            values: [4800000, 6500000, 5700000, 8200000, 7100000, 9600000, 10800000],
        },
        '30d': {
            btnText: '30 hari',
            title: 'Revenue Bulanan',
            kpi: {
                revenue: 'Rp184.500.000',
                orders: '1.140',
                avg: 'Rp161.800',
                customers: '175',
            },
            labels: ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'],
            values: [38000000, 44500000, 49000000, 53000000],
        },
    };

    function formatRupiah(num) {
        return 'Rp' + num.toLocaleString('id-ID');
    }

    function renderLineChart(periodKey) {
        const data = datasets[periodKey];
        if (!data || !svg) return;

        // Update KPI & Judul
        chartTitle.textContent = data.title;
        toggleBtn.textContent = data.btnText;
        statRevenue.textContent = data.kpi.revenue;
        statOrders.textContent = data.kpi.orders;
        statAvgOrder.textContent = data.kpi.avg;
        statNewCustomers.textContent = data.kpi.customers;

        const width = 460;
        const height = 175;
        const padX = 18;
        const padTop = 22;
        const padBottom = 18;

        const minVal = Math.min(...data.values) * 0.8;
        const maxVal = Math.max(...data.values) * 1.08;
        const stepX = (width - padX * 2) / (data.values.length - 1);

        const points = data.values.map((val, idx) => {
            const x = padX + idx * stepX;
            const ratio = (val - minVal) / (maxVal - minVal || 1);
            const y = height - padBottom - ratio * (height - padTop - padBottom);
            return { x, y, val, label: data.labels[idx] };
        });

        const lineCoords = points.map((p) => `${p.x},${p.y}`).join(' ');
        const areaCoords = `${points[0].x},${height - padBottom} ${lineCoords} ${points[points.length - 1].x},${height - padBottom}`;

        svg.innerHTML = `
            <polygon class="chart-area-path" points="${areaCoords}"></polygon>
            <polyline class="chart-line-path" points="${lineCoords}"></polyline>
            ${points
                .map(
                    (p) => `
                <circle
                    class="chart-dot"
                    cx="${p.x}"
                    cy="${p.y}"
                    r="4.2"
                    data-label="${p.label}"
                    data-value="${formatRupiah(p.val)}"
                ></circle>
            `
                )
                .join('')}
        `;

        // Label hari / minggu di bawah grafik
        xLabelsContainer.innerHTML = data.labels.map((lbl) => `<span>${lbl}</span>`).join('');

        // Tooltip interaktif saat hover titik grafik
        svg.querySelectorAll('.chart-dot').forEach((dot) => {
            dot.addEventListener('mouseenter', () => {
                const cx = Number(dot.getAttribute('cx'));
                const cy = Number(dot.getAttribute('cy'));
                const rect = svg.getBoundingClientRect();
                const scaleX = rect.width / width;
                const scaleY = rect.height / height;

                tooltip.textContent = `${dot.dataset.label}: ${dot.dataset.value}`;
                tooltip.style.left = `${cx * scaleX}px`;
                tooltip.style.top = `${cy * scaleY}px`;
                tooltip.classList.add('visible');
            });

            dot.addEventListener('mouseleave', () => {
                tooltip.classList.remove('visible');
            });
        });
    }

    toggleBtn.addEventListener('click', () => {
        const nextPeriod = toggleBtn.dataset.period === '7d' ? '30d' : '7d';
        toggleBtn.dataset.period = nextPeriod;
        renderLineChart(nextPeriod);
    });

    renderLineChart('7d');
});