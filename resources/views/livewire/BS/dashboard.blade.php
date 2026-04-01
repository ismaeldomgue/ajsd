@push('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
    <style>
        .pivot-table th, .pivot-table td {
            white-space: nowrap;
            font-size: .82rem;
        }

        .pivot-table th.col-seance {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            min-width: 36px;
            max-width: 48px;
            padding: 8px 4px;
            text-align: left;
            vertical-align: bottom;
        }

        .pivot-table td.amount {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .pivot-table tfoot td {
            font-weight: 700;
            background-color: #f8f9fa !important;
        }

        .pivot-table .row-total {
            font-weight: 700;
        }

        .pivot-table .zero {
            color: #bbb;
        }

        .widget-1 .widget-round {
            flex-shrink: 0;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/chart/apex-chart/apex-chart.js') }}"></script>

    <script>
        (function () {
            // ── Palette ──
            var palette = ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#3b82f6', '#a855f7', '#14b8a6', '#f97316', '#ec4899', '#64748b'];

            var dtLang = {
                search: 'Rechercher :',
                lengthMenu: 'Afficher _MENU_ membres',
                info: 'Membres _START_ à _END_ sur _TOTAL_',
                paginate: {previous: '‹', next: '›'},
                zeroRecords: 'Aucun membre trouvé',
                emptyTable: 'Aucune donnée disponible',
            };

            var dtConfig = {
                pageLength: 5,
                lengthMenu: [5, 10, 25, -1],
                ordering: true,
                order: [[0, 'asc']],
                columnDefs: [{orderable: false, targets: '_all'},
                    {orderable: true, targets: 0}],
                language: dtLang,
            };

            function init() {
                // ── DataTables ──
                if ($('#pivot-coti').length) $('#pivot-coti').DataTable(dtConfig);
                if ($('#pivot-prets').length) $('#pivot-prets').DataTable(dtConfig);

                // ── Camembert cotisations par membre ──
                var elCoti = document.querySelector('#chart-coti');
                if (elCoti) {
                    var labels = @json($chartCotiLabels);
                    var data = @json($chartCotiData);
                    new ApexCharts(elCoti, {
                        chart: {type: 'donut', height: 260, toolbar: {show: false}},
                        series: data,
                        labels: labels,
                        colors: palette.slice(0, labels.length),
                        legend: {position: 'right', fontSize: '12px'},
                        plotOptions: {pie: {donut: {size: '60%'}}},
                        dataLabels: {
                            enabled: true, formatter: function (val) {
                                return val.toFixed(1) + '%';
                            }
                        },
                        tooltip: {
                            y: {
                                formatter: function (val) {
                                    return new Intl.NumberFormat('fr-FR').format(val) + ' FCFA';
                                }
                            }
                        },
                        responsive: [{breakpoint: 640, options: {legend: {position: 'bottom'}}}],
                    }).render();
                }

                // ── Camembert statuts des prêts ──
                var elStatuts = document.querySelector('#chart-statuts');
                if (elStatuts) {
                    var statLabels = @json(array_keys($statutsPrets));
                    var statData = @json(array_values($statutsPrets));
                    new ApexCharts(elStatuts, {
                        chart: {type: 'donut', height: 260, toolbar: {show: false}},
                        series: statData,
                        labels: statLabels,
                        colors: ['#22c55e', '#f59e0b', '#6366f1'],
                        legend: {position: 'right', fontSize: '12px'},
                        plotOptions: {pie: {donut: {size: '60%'}}},
                        dataLabels: {
                            enabled: true, formatter: function (val) {
                                return val.toFixed(1) + '%';
                            }
                        },
                        tooltip: {
                            y: {
                                formatter: function (val) {
                                    return val + ' prêt(s)';
                                }
                            }
                        },
                        responsive: [{breakpoint: 640, options: {legend: {position: 'bottom'}}}],
                    }).render();
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>
@endpush

<div class="container-fluid">

    {{-- ══ KPI WIDGETS ══ --}}
    <div class="row">

        {{-- Solde AJSD --}}
        <div class="col-xxl col-xl-3 col-sm-6">
            <div class="card widget-1">
                <div class="card-body">
                    <div class="widget-content">
                        <div class="widget-round primary">
                            <div class="bg-round">
                                <svg class="svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-home') }}"></use>
                                </svg>
                                <svg class="half-circle svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h4>{{ $compteAjsd ? number_format($compteAjsd->sde, 0, ',', ' ') . ' FCFA' : '—' }}</h4>
                            <span class="f-light">Solde AJSD (BS)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total cotisations membres --}}
        <div class="col-xxl col-xl-3 col-sm-6">
            <div class="card widget-1">
                <div class="card-body">
                    <div class="widget-content">
                        <div class="widget-round success">
                            <div class="bg-round">
                                <svg class="svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#rate') }}"></use>
                                </svg>
                                <svg class="half-circle svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h4>{{ number_format($totalCotisations, 0, ',', ' ') }} FCFA</h4>
                            <span class="f-light">Total cotisations</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Prêts en cours --}}
        <div class="col-xxl col-xl-3 col-sm-6">
            <div class="card widget-1">
                <div class="card-body">
                    <div class="widget-content">
                        <div class="widget-round secondary">
                            <div class="bg-round">
                                <svg class="svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#cart') }}"></use>
                                </svg>
                                <svg class="half-circle svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h4>{{ number_format($totalSoldePretsEnCours, 0, ',', ' ') }} FCFA</h4>
                            <span class="f-light">Solde prêts en cours</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Prêts en retard --}}
        <div class="col-xxl col-xl-3 col-sm-6">
            <div class="card widget-1">
                <div class="card-body">
                    <div class="widget-content">
                        <div class="widget-round warning">
                            <div class="bg-round">
                                <svg class="svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#return-box') }}"></use>
                                </svg>
                                <svg class="half-circle svg-fill">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h4>{{ number_format($totalInteretPrets, 0, ',', ' ') }} FCFA</h4>
                            <span class="f-light">Total interêts prêts</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- /row KPIs --}}

    {{-- ══ GRAPHES ══ --}}
    <div class="row">

        {{-- Donut cotisations par membre --}}
        <div class="col-xl-6 col-sm-12">
            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <h5 class="mb-0">Cotisations — répartition par membre</h5>
                </div>
                <div class="card-body">
                    @if(count($chartCotiLabels) > 0)
                        <div id="chart-coti"></div>
                    @else
                        <p class="text-muted text-center py-4 mb-0">Aucune cotisation enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Donut statuts des prêts --}}
        <div class="col-xl-6 col-sm-12">
            <div class="card">
                <div class="card-header pb-0 card-no-border">
                    <h5 class="mb-0">Prêts — répartition par statut</h5>
                </div>
                <div class="card-body">
                    @if(array_sum($statutsPrets) > 0)
                        <div id="chart-statuts"></div>
                    @else
                        <p class="text-muted text-center py-4 mb-0">Aucun prêt enregistré.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>{{-- /row graphes --}}

    {{-- ══ TABLEAU CROISÉ COTISATIONS ══ --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0 card-no-border d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Cotisations par membre et par séance</h5>
                    <a href="{{ route('banque-scolaire.cotisations') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fa fa-plus me-1"></i>Saisir
                    </a>
                </div>
                <div class="card-body pt-2" wire:ignore>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle pivot-table mb-0" id="pivot-coti">
                            <thead class="table-light">
                            <tr>
                                <th style="min-width:140px;">Membre</th>
                                @foreach($seances as $seance)
                                    <th class="col-seance text-center">
                                        {{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/y') }}
                                    </th>
                                @endforeach
                                <th class="text-end" style="min-width:90px;">Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users as $user)
                                @php
                                    $rowTotal = 0;
                                    foreach ($seances as $s) { $rowTotal += $cotisationsPivot[$user->id][$s->id] ?? 0; }
                                @endphp
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    @foreach($seances as $seance)
                                        @php $val = $cotisationsPivot[$user->id][$seance->id] ?? 0; @endphp
                                        <td class="amount {{ $val == 0 ? 'zero' : '' }}">
                                            {{ $val != 0 ? number_format($val, 0, ',', ' ') : '—' }}
                                        </td>
                                    @endforeach
                                    <td class="amount row-total">{{ number_format($rowTotal, 0, ',', ' ') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot class="table-light">
                            @php $grandTotalCoti = array_sum($cotisationsTotauxSeance); @endphp
                            <tr>
                                <td class="fw-bold">Totaux</td>
                                @foreach($seances as $seance)
                                    @php $col = $cotisationsTotauxSeance[$seance->id] ?? 0; @endphp
                                    <td class="amount">{{ $col != 0 ? number_format($col, 0, ',', ' ') : '—' }}</td>
                                @endforeach
                                <td class="amount">{{ number_format($grandTotalCoti, 0, ',', ' ') }}</td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                    @if($seances->isEmpty())
                        <p class="text-muted text-center mt-3 mb-0">Aucune séance enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ══ TABLEAU CROISÉ PRÊTS ══ --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0 card-no-border d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Prêts octroyés par membre et par séance</h5>
                    <a href="{{ route('prets-bs.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-plus me-1"></i>Gérer
                    </a>
                </div>
                <div class="card-body pt-2" wire:ignore>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle pivot-table mb-0" id="pivot-prets">
                            <thead class="table-light">
                            <tr>
                                <th style="min-width:140px;">Membre</th>
                                @foreach($seances as $seance)
                                    <th class="col-seance text-center">
                                        {{ \Carbon\Carbon::parse($seance->date_seance)->format('d/m/y') }}
                                    </th>
                                @endforeach
                                <th class="text-end" style="min-width:90px;">Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($users as $user)
                                @php
                                    $rowTotal = 0;
                                    foreach ($seances as $s) { $rowTotal += $pretsPivot[$user->id][$s->id] ?? 0; }
                                @endphp
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    @foreach($seances as $seance)
                                        @php $val = $pretsPivot[$user->id][$seance->id] ?? 0; @endphp
                                        <td class="amount {{ $val == 0 ? 'zero' : '' }}">
                                            {{ $val != 0 ? number_format($val, 0, ',', ' ') : '—' }}
                                        </td>
                                    @endforeach
                                    <td class="amount row-total">{{ number_format($rowTotal, 0, ',', ' ') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot class="table-light">
                            @php $grandTotalPret = array_sum($pretsTotauxSeance); @endphp
                            <tr>
                                <td class="fw-bold">Totaux</td>
                                @foreach($seances as $seance)
                                    @php $col = $pretsTotauxSeance[$seance->id] ?? 0; @endphp
                                    <td class="amount">{{ $col != 0 ? number_format($col, 0, ',', ' ') : '—' }}</td>
                                @endforeach
                                <td class="amount">{{ number_format($grandTotalPret, 0, ',', ' ') }}</td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                    @if($seances->isEmpty())
                        <p class="text-muted text-center mt-3 mb-0">Aucune séance enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
