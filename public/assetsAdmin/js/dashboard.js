/*
|--------------------------------------------------------------------------
| FLEURS DE NAYLA - ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // 1. DATA DARI LARAVEL
    // ==========================================

    const dataDashboard = window.dashboardData || {};

    const pendapatanBulanan =
        (dataDashboard.pendapatanBulanan || []).map(Number);

    const pesananBulanan =
        (dataDashboard.pesananBulanan || []).map(Number);

    const labelStatusPesanan =
        dataDashboard.labelStatusPesanan || [];

    const jumlahPesananPerStatus =
        (dataDashboard.jumlahPesananPerStatus || []).map(Number);


    // ==========================================
    // 2. KONFIGURASI WARNA
    // ==========================================

    const warna = {
        pink: '#D9A6B0',
        rose: '#8F6672',
        sage: '#A3B5A0',
        cream: '#F8F3EF',
        cokelat: '#514544',
        abu: '#887B78'
    };


    // ==========================================
    // 3. FORMAT RUPIAH
    // ==========================================

    function formatRupiah(nilai) {

        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(nilai);

    }


    // ==========================================
    // 4. MOBILE SIDEBAR
    // ==========================================

    const sidebar = document.querySelector('.sidebar-wrapper');
    const toggleBtn = document.querySelector('.sidebar-toggle-btn');

    let overlay = document.querySelector('.sidebar-overlay');

    if (!overlay) {

        overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';

        document.body.appendChild(overlay);

    }

    if (toggleBtn && sidebar) {

        toggleBtn.addEventListener('click', function (e) {

            e.stopPropagation();

            sidebar.classList.toggle('show');

            overlay.classList.toggle(
                'show',
                sidebar.classList.contains('show')
            );

        });

        overlay.addEventListener('click', function () {

            sidebar.classList.remove('show');
            overlay.classList.remove('show');

        });

    }


    // ==========================================
    // 5. GRAFIK PENJUALAN
    // ==========================================

    const revenueChartEl = document.querySelector('#revenue-chart');

    if (revenueChartEl && typeof ApexCharts !== 'undefined') {

        const bulan = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ];

        const adaPendapatan = pendapatanBulanan.some(
            nilai => nilai > 0
        );

        const revenueOptions = {

            series: [
                {
                    name: 'Pendapatan',
                    data: adaPendapatan ? pendapatanBulanan : []
                }
            ],

            chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                },
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },

            colors: [warna.rose],

            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '48%',
                    borderRadius: 4
                }
            },

            dataLabels: {
                enabled: false
            },

            legend: {
                show: false
            },

            grid: {
                borderColor: '#EDE3DF',
                strokeDashArray: 4
            },

            xaxis: {
                categories: bulan,

                labels: {
                    style: {
                        colors: warna.abu
                    }
                }
            },

            yaxis: {
                min: 0,

                labels: {
                    formatter: function (value) {
                        return formatRupiah(value);
                    },

                    style: {
                        colors: warna.abu
                    }
                }
            },

            tooltip: {
                y: {
                    formatter: function (value) {
                        return formatRupiah(value);
                    }
                },

                theme: 'light'
            },

            noData: {
                text: 'Belum ada data penjualan',
                align: 'center',
                verticalAlign: 'middle',
                style: {
                    color: warna.abu,
                    fontSize: '13px'
                }
            }

        };

        const revenueChart = new ApexCharts(
            revenueChartEl,
            revenueOptions
        );

        revenueChart.render();

    }


    // ==========================================
    // 6. GRAFIK STATUS PESANAN
    // ==========================================

    const viewsChartEl = document.querySelector('#views-chart');

    if (viewsChartEl && typeof ApexCharts !== 'undefined') {

        const viewsOptions = {

            series: jumlahPesananPerStatus,

            chart: {
                type: 'donut',
                height: 270,
                fontFamily: 'Plus Jakarta Sans, sans-serif'
            },

            labels: labelStatusPesanan,

            colors: [
                warna.pink,
                warna.rose,
                warna.sage,
                '#D89A55',
                '#B9AAA5'
            ],

            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',

                labels: {
                    colors: warna.abu
                }
            },

            dataLabels: {
                enabled: false
            },

            plotOptions: {
                pie: {
                    donut: {
                        size: '72%',

                        labels: {

                            show: true,

                            name: {
                                show: true,
                                color: warna.abu
                            },

                            value: {
                                show: true,
                                color: warna.cokelat
                            },

                            total: {
                                show: true,
                                label: 'Total Pesanan',
                                color: warna.abu,

                                formatter: function (w) {

                                    return w.globals.seriesTotals.reduce(
                                        (total, nilai) => total + nilai,
                                        0
                                    );

                                }
                            }

                        }
                    }
                }
            },

            tooltip: {
                theme: 'light'
            },

            noData: {
                text: 'Belum ada data pesanan',
                align: 'center',
                verticalAlign: 'middle',
                style: {
                    color: warna.abu
                }
            }

        };

        const viewsChart = new ApexCharts(
            viewsChartEl,
            viewsOptions
        );

        viewsChart.render();

    }


    // ==========================================
    // 7. GRAFIK MINI
    // ==========================================

    function buatSparkline(
        elementId,
        nama,
        warnaGrafik,
        data,
        formatCurrency = false
    ) {

        const element = document.querySelector(elementId);

        if (!element || typeof ApexCharts === 'undefined') {
            return;
        }

        const options = {

            series: [
                {
                    name: nama,
                    data: data
                }
            ],

            chart: {
                type: 'area',
                height: 45,

                sparkline: {
                    enabled: true
                }
            },

            stroke: {
                curve: 'smooth',
                width: 2
            },

            fill: {
                opacity: 0.15,
                type: 'solid'
            },

            colors: [warnaGrafik],

            tooltip: {

                y: {

                    formatter: function (value) {

                        return formatCurrency
                            ? formatRupiah(value)
                            : value + ' pesanan';

                    }

                }

            }

        };

        const chart = new ApexCharts(element, options);

        chart.render();

    }


    // Grafik pendapatan
    buatSparkline(
        '#income-sparkline',
        'Pendapatan',
        warna.rose,
        pendapatanBulanan,
        true
    );


    // Grafik pesanan
    buatSparkline(
        '#return-sparkline',
        'Pesanan',
        warna.pink,
        pesananBulanan
    );


    // ==========================================
    // 8. PEMILIHAN TANGGAL
    // ==========================================

    const datePickerTrigger = document.querySelector(
        '#date-picker-trigger'
    );

    const selectedRangeText = document.querySelector(
        '#selected-date-range'
    );

    if (
        datePickerTrigger &&
        selectedRangeText &&
        typeof flatpickr !== 'undefined'
    ) {

        flatpickr(datePickerTrigger, {

            mode: 'range',
            dateFormat: 'd-m-Y',
            allowInput: false,

            onChange: function (selectedDates, dateStr, instance) {

                if (selectedDates.length === 2) {

                    const mulai = instance.formatDate(
                        selectedDates[0],
                        'd-m-Y'
                    );

                    const selesai = instance.formatDate(
                        selectedDates[1],
                        'd-m-Y'
                    );

                    selectedRangeText.textContent =
                        mulai + ' - ' + selesai;

                } else if (selectedDates.length === 1) {

                    selectedRangeText.textContent =
                        instance.formatDate(
                            selectedDates[0],
                            'd-m-Y'
                        );

                }

            }

        });

    }


    // ==========================================
    // 9. SIDEBAR DESKTOP
    // ==========================================

    const desktopToggleBtn = document.querySelector(
        '#desktop-sidebar-toggle'
    );

    if (desktopToggleBtn) {

        desktopToggleBtn.addEventListener('click', function () {

            document.body.classList.toggle('sidebar-minimized');

            const icon = desktopToggleBtn.querySelector('i');

            if (icon) {

                icon.className =
                    document.body.classList.contains('sidebar-minimized')
                        ? 'bi bi-chevron-bar-right'
                        : 'bi bi-chevron-bar-left';

            }

            setTimeout(function () {

                window.dispatchEvent(new Event('resize'));

            }, 300);

        });

    }


    // ==========================================
    // 10. FULLSCREEN
    // ==========================================

    const fullscreenBtn = document.querySelector('#btn-fullscreen');

    if (fullscreenBtn) {

        fullscreenBtn.addEventListener('click', function () {

            if (!document.fullscreenElement) {

                document.documentElement.requestFullscreen()
                    .catch(function (error) {
                        console.error(error);
                    });

            } else {

                document.exitFullscreen()
                    .catch(function (error) {
                        console.error(error);
                    });

            }

        });

        document.addEventListener('fullscreenchange', function () {

            const icon = fullscreenBtn.querySelector('i');

            if (!icon) return;

            icon.className = document.fullscreenElement
                ? 'bi bi-fullscreen-exit'
                : 'bi bi-arrows-fullscreen';

        });

    }

});