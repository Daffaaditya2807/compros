@php
    $colors = ['#5350e9', '#ff6b6b', '#51cf66']; // 3 warna
@endphp
<x-layout-admin>
    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5 d-flex justify-content-start">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon purple mb-2">
                                            <i class="iconly-boldShow"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Produk</h6>
                                        <h6 class="font-extrabold mb-0">{{ $productCount }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5 d-flex justify-content-start">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon blue mb-2">
                                            <i class="iconly-boldProfile"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Portofolio</h6>
                                        <h6 class="font-extrabold mb-0">{{ $portfolioCount }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5 d-flex justify-content-start">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                        <div class="stats-icon green mb-2">
                                            <i class="iconly-boldAdd-User"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Artikel</h6>
                                        <h6 class="font-extrabold mb-0">{{ $articleCount }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Statistik View</h4>
                    </div>
                    <div class="card-body">
                        <div id="bar"></div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4>Produk Leads</h4>
                            </div>
                            <div class="card-body">
                                @foreach ($topLeadProducts as $index => $product)
                                    <div class="row">
                                        <div class="col-7">
                                            <div class="d-flex align-items-center">
                                                <svg class="bi text-primary" width="32" height="32"
                                                    fill="blue" style="width:10px">
                                                    <use
                                                        xlink:href="assets/static/images/bootstrap-icons.svg#circle-fill" />
                                                </svg>
                                                <h5 class="mb-0 ms-3">{{ $product['name'] }}</h5>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <h5 class="mb-0 text-end">{{ array_sum($product['data']) }}</h5>
                                        </div>
                                        <div class="col-12">
                                            <div id="chart-{{ $index }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4>Top Artikel</h4>
                            </div>
                            <div class="card-body">
                                @foreach ($topViewsArticles as $index => $article)
                                    <div class="row">
                                        <div class="col-7">
                                            <div class="d-flex align-items-center">
                                                <svg class="bi text-primary" width="32" height="32"
                                                    fill="blue" style="width:10px">
                                                    <use
                                                        xlink:href="assets/static/images/bootstrap-icons.svg#circle-fill" />
                                                </svg>
                                                <h5 class="mb-0 ms-3">{{ $article['title'] }}</h5>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <h5 class="mb-0 text-end">{{ array_sum($article['data']) }}</h5>
                                        </div>
                                        <div class="col-12">
                                            <div id="chart-article-{{ $index }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Pesan Terbaru</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-lg">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Pesan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="col-3">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Si Cantik</p>
                                                    </div>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Congratulations on your graduation!</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-3">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Si Ganteng</p>
                                                    </div>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Wow amazing design! Can you make another tutorial
                                                        for
                                                        this design?</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @section('myScript')
        <script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var barOptions = {
                    series: [{
                            name: "Produk",
                            data: @json($productView),
                        },
                        {
                            name: "Portofolio",
                            data: @json($portfolioView),
                        },
                        {
                            name: "Artikel",
                            data: @json($articleView),
                        },
                    ],
                    chart: {
                        type: "bar",
                        height: 350,
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: "55%",
                            endingShape: "rounded",
                        },
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ["transparent"],
                    },
                    xaxis: {
                        categories: @json($labels),
                    },
                    yaxis: {
                        title: {
                            text: "View",
                        },
                    },
                    fill: {
                        opacity: 1,
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return "Dilihat " + val + " Kali";
                            },
                        },
                    },
                };

                var chart = new ApexCharts(document.querySelector("#bar"), barOptions);
                chart.render();
            });

            @foreach ($topLeadProducts as $index => $product)
                var options{{ $index }} = {
                    series: [{
                        name: "{{ $product['name'] }}",
                        data: @json($product['data']),
                    }],
                    chart: {
                        height: 80,
                        type: "area",
                        toolbar: {
                            show: false,
                        },
                    },
                    colors: ["{{ $colors[$index] }}"],
                    stroke: {
                        width: 2,
                    },
                    grid: {
                        show: false,
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    xaxis: {
                        categories: @json($labels),
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false,
                        },
                        labels: {
                            show: false,
                        },
                    },
                    yaxis: {
                        labels: {
                            show: false,
                        },
                    },
                    tooltip: {
                        x: {
                            show: true,
                        },
                    },
                };

                var chart{{ $index }} = new ApexCharts(document.querySelector("#chart-{{ $index }}"),
                    options{{ $index }});
                chart{{ $index }}.render();
            @endforeach

            @foreach ($topViewsArticles as $index => $article)
                var options{{ $index }} = {
                    series: [{
                        name: "{{ $article['title'] }}",
                        data: @json($article['data']),
                    }],
                    chart: {
                        height: 80,
                        type: "area",
                        toolbar: {
                            show: false,
                        },
                    },
                    colors: ["{{ $colors[$index] }}"],
                    stroke: {
                        width: 2,
                    },
                    grid: {
                        show: false,
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    xaxis: {
                        categories: @json($labels),
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false,
                        },
                        labels: {
                            show: false,
                        },
                    },
                    yaxis: {
                        labels: {
                            show: false,
                        },
                    },
                    tooltip: {
                        x: {
                            show: true,
                        },
                    },
                };

                var chart{{ $index }} = new ApexCharts(document.querySelector("#chart-article-{{ $index }}"),
                    options{{ $index }});
                chart{{ $index }}.render();
            @endforeach
        </script>
    @endsection
</x-layout-admin>
