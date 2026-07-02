<div class="card-body">
    <div class="row mb-3">
        <div class="col-12">
            @php($params = session('dash_params'))
            @if ($params['zone_id'] != 'all')
                @php($zone_name = \App\Models\Zone::where('id', $params['zone_id'])->first()->name)
            @else
                @php($zone_name = translate('All'))
            @endif
            <div class="d-flex flex-wrap justify-content-center align-items-center">
                <span class="h5 m-0 mr-3 fz--11 d-flex align-items-center mb-2 mb-md-0">
                    <span class="legend-indicator bg-7ECAFF"></span>
                    <span>Delivered Orders</span> <span></span>
                </span>
                <span class="h5 m-0 fz--11 d-flex align-items-center mb-2 mb-md-0">
                    <span class="legend-indicator bg-0661CB"></span>
                    <span></span>Cancelled Orders<span></span>
                </span> &nbsp;&nbsp;

            </div>
        </div>
        <div class="col-12">
            <div class="text-right mt--xl--10"><span class="badge badge-soft--info">{{ translate('messages.zone') }} :
                    {{ $zone_name }}</span>
            </div>
        </div>
    </div>
    <!-- End Row -->

    <!-- Bar Chart -->
    <div class="d-flex align-items-center">
        <div class="chart--extension">
            {{ \App\CentralLogics\Helpers::currency_symbol() }}({{ translate('messages.currency') }})
        </div>
        <div class="chartjs-custom w-75 flex-grow-1">
            <canvas id="updatingData" class="h-20rem"
                data-hs-chartjs-options='{
                    "type": "bar",
                    "data": {
                      "labels": ["Jan","Feb","Mar","April","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
                      "datasets": [{
                        "data": [{{ $delivered_orders[1] }},{{ $delivered_orders[2] }},{{ $delivered_orders[3] }},{{ $delivered_orders[4] }},{{ $delivered_orders[5] }},{{ $delivered_orders[6] }},{{ $delivered_orders[7] }},{{ $delivered_orders[8] }},{{ $delivered_orders[9] }},{{ $delivered_orders[10] }},{{ $delivered_orders[11] }},{{ $delivered_orders[12] }}],
                        "backgroundColor": "#7ECAFF",
                        "hoverBackgroundColor": "#7ECAFF",
                        "borderColor": "#7ECAFF"
                      },
                      {
                        "data": [{{ $canceled_orders[1] }},{{ $canceled_orders[2] }},{{ $canceled_orders[3] }},{{ $canceled_orders[4] }},{{ $canceled_orders[5] }},{{ $canceled_orders[6] }},{{ $canceled_orders[7] }},{{ $canceled_orders[8] }},{{ $canceled_orders[9] }},{{ $canceled_orders[10] }},{{ $canceled_orders[11] }},{{ $canceled_orders[12] }}],
                        "backgroundColor": "#0661CB",
                        "borderColor": "#0661CB"
                      }


                      ]
                    },
                    "options": {
                      "scales": {
                        "yAxes": [{
                          "gridLines": {
                            "color": "#e7eaf3",
                            "drawBorder": false,
                            "zeroLineColor": "#e7eaf3"
                          },
                          "ticks": {
                            "beginAtZero": true,
                            "stepSize": {{ ceil(array_sum($total_sell) / 10000) * 2000 }},
                            "fontSize": 12,
                            "fontColor": "#373D3F",
                            "fontFamily": "Open Sans, sans-serif",
                            "padding": 10
                          }
                        }],
                        "xAxes": [{
                          "gridLines": {
                            "display": false,
                            "drawBorder": false
                          },
                          "ticks": {
                            "fontSize": 12,
                            "fontColor": "#373D3F",
                            "fontFamily": "Open Sans, sans-serif",
                            "padding": 5
                          },
                          "categoryPercentage": 0.3,
                          "maxBarThickness": "10"
                        }]
                      },
                      "cornerRadius": 5,
                      "tooltips": {
                        "prefix": " ",
                        "hasIndicator": true,
                        "mode": "index",
                        "intersect": false
                      },
                      "hover": {
                        "mode": "nearest",
                        "intersect": true
                      }
                    }
                  }'>
            </canvas>
        </div>
    </div>
    <!-- End Bar Chart -->
</div>

@push('script')
    <script src="{{ asset('assets/admin') }}/vendor/chart.js/dist/Chart.min.js"></script>
    <script src="{{ asset('assets/admin') }}/vendor/chart.js.extensions/chartjs-extensions.js"></script>
    <script src="{{ asset('assets/admin') }}/vendor/chartjs-plugin-datalabels/dist/chartjs-plugin-datalabels.min.js">
    </script>
@endpush

<script>
    // INITIALIZATION OF CHARTJS
    // =======================================================
    Chart.plugins.unregister(ChartDataLabels);

    $('.js-chart').each(function() {
        $.HSCore.components.HSChartJS.init($(this));
    });

    var updatingChart = $.HSCore.components.HSChartJS.init($('#updatingData'));
</script>
