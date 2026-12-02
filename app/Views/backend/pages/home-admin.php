<?= $this->extend('backend/layout/pages-layout') ?>
<?= $this->section('content') ?>


<?php

use CodeIgniter\I18n\Time;

$candidatesList = get_votes_candidates();
$c0 = $candidatesList[0] ?? (object) ['name' => get_candidates()[0]->name ?? '', 'votes' => 0];
$c1 = $candidatesList[1] ?? (object) ['name' => get_candidates()[1]->name ?? '', 'votes' => 0];

$c0Votes        = (int) $c0->votes;
$c1Votes        = (int) $c1->votes;
$validVotes     = $c0Votes + $c1Votes;
$eligibleVoters = (int) count_voters();
$totalVotes     = (int) count_votes();
$blankVotes     = (int) get_votes_blank();
$absentVoters   = max(0, $eligibleVoters - $totalVotes);
$attendancePct  = $eligibleVoters > 0 ? ($totalVotes / $eligibleVoters) * 100 : 0;
$absenteeismPct = $eligibleVoters > 0 ? ($absentVoters / $eligibleVoters) * 100 : 0;

?>

<div class="page-header">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="pull-left">
                <div class="title">
                    <h4>Resultados</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= route_to('admin.home'); ?>">Inicio</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Resultados
                        </li>
                    </ol>
                </nav>
            </div>
            <div class="pull-right">
                <a href="<?= route_to('get-results-pdf'); ?>" target="_blank" class="btn btn-outline-primary btn-sm p-2">
                    <i class="icon-copy fa fa-file-pdf-o" aria-hidden="true"></i>&ensp;<b>Exportar a PDF</b>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-md-12 col-sm-12 mb-20">
        <div class="card text-white bg-info card-box">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-12" style="align-content:center;">
                        <h5 class="text-white">Elecciones del Sindicato de Trabajadores de la Corte Superior de Justicia de La Libertad 2027-2028</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-results">
                    <tbody>
                        <tr>
                            <td scope="col" width="" rowspan="4" style="text-align: right; vertical-align: middle;">
                                <h1 class="text-white"><i class="icon-copy dw dw-edit-1"></i></h1>
                            </td>
                            <td scope="col" width="65%" id="td-width-results">
                                <h6 class="text-white">ELECTORES HÁBILES: <?= number_format(count_voters(), 0, '', ',') ?></h6>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h6 class="text-white">
                                    TOTAL DE VOTOS EMITIDOS:
                                    <span id="live-total-votes"><?= number_format((int) count_votes(), 0, '', ',') ?></span>
                                </h6>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h6 class="text-white">
                                    ACTUALIZADO EL
                                    <span id="live-updated-date"><?= Time::now('America/Lima')->format('d/m/Y') ?></span>
                                    A LAS
                                    <span id="live-updated-time"><?= Time::now('America/Lima')->format('H:i:s') ?></span>
                                </h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="pd-20 card-box mb-30">
    <div class="clearfix mb-20">
        <div class="pull-left">
            <h4 class="text-blue h4">Total de Votos</h4>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table text-center">
            <tbody>
                <tr>
                    <th scope="col">LISTAS INSCRITAS</th>
                    <th scope="col">TOTAL</th>
                    <th scope="col">% VÁLIDOS</th>
                    <th scope="col">% EMITIDOS</th>
                </tr>
                <tr>
                    <td scope="row" id="cand-0-name"><?= esc($c0->name) ?></td>
                    <td id="cand-0-votes"><?= number_format($c0Votes, 0, '', ',') ?></td>
                    <td id="cand-0-pct-valid"><?= number_format($validVotes > 0 ? ($c0Votes / $validVotes) * 100 : 0, 3, '.', '') ?> %</td>
                    <td id="cand-0-pct-emitted"><?= number_format($totalVotes > 0 ? ($c0Votes / $totalVotes) * 100 : 0, 3, '.', '') ?> %</td>
                </tr>
                <tr>
                    <td scope="row" id="cand-1-name"><?= esc($c1->name) ?></td>
                    <td id="cand-1-votes"><?= number_format($c1Votes, 0, '', ',') ?></td>
                    <td id="cand-1-pct-valid"><?= number_format($validVotes > 0 ? ($c1Votes / $validVotes) * 100 : 0, 3, '.', '') ?> %</td>
                    <td id="cand-1-pct-emitted"><?= number_format($totalVotes > 0 ? ($c1Votes / $totalVotes) * 100 : 0, 3, '.', '') ?> %</td>
                </tr>
                <tr>
                    <td scope="row">TOTAL DE VOTOS VÁLIDOS</td>
                    <td id="valid-votes-total"><?= number_format($validVotes, 0, '', ',') ?></td>
                    <td id="valid-votes-pct-valid"><?= number_format($validVotes > 0 ? 100 : 0, 3, '.', '') ?> %</td>
                    <td id="valid-votes-pct-emitted"><?= number_format($totalVotes > 0 ? ($validVotes / $totalVotes) * 100 : 0, 3, '.', '') ?> %</td>
                </tr>
                <tr>
                    <td scope="row">VOTOS EN BLANCO</td>
                    <td id="blank-votes-total"><?= number_format($blankVotes, 0, '', ',') ?></td>
                    <td></td>
                    <td id="blank-votes-pct-emitted"><?= number_format($totalVotes > 0 ? ($blankVotes / $totalVotes) * 100 : 0, 3, '.', '') ?> %</td>
                </tr>
                <tr>
                    <td scope="row">TOTAL DE VOTOS EMITIDOS</td>
                    <td id="emitted-votes-total"><?= number_format($totalVotes, 0, '', ',') ?></td>
                    <td></td>
                    <td id="emitted-votes-pct"><?= number_format($totalVotes > 0 ? (($validVotes + $blankVotes) / $totalVotes) * 100 : 0, 3, '.', '') ?> %</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="pd-20 card-box mb-30">
    <div class="clearfix mb-20">
        <div class="pull-left">
            <h4 class="text-blue h4">Participación</h4>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table text-center">
            <tbody>
                <tr>
                    <th scope="col" colspan="4">ELECTORES HÁBILES</th>
                </tr>
                <tr>
                    <td scope="row" colspan="4"><?= number_format($eligibleVoters, 0, '', ',') ?></td>
                </tr>
                <tr>
                    <th scope="col" colspan="2">PARTICIPACIÓN</th>
                    <th scope="col" colspan="2">AUSENTISMO</th>
                </tr>
                <tr>
                    <td scope="row">TOTAL ASISTENTES</td>
                    <td>% TOTAL ASISTENTES</td>
                    <td>TOTAL AUSENTES</td>
                    <td>% TOTAL AUSENTES</td>
                </tr>
                <tr>
                    <td scope="row" id="part-total-attendees"><?= number_format($totalVotes, 0, '', ',') ?></td>
                    <td id="part-attendance-pct"><?= number_format($attendancePct, 3, '.', '') ?> %</td>
                    <td id="part-absent-voters"><?= number_format($absentVoters, 0, '', ',') ?></td>
                    <td id="part-absenteeism-pct"><?= number_format($absenteeismPct, 3, '.', '') ?> %</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 col-md-6 mb-20">
        <div class="card-box height-100-p pd-20">
            <div id="chart_bar_1" style="height: 560px;"></div>
        </div>
    </div>
    <div class="col-lg-6 col-md-6 mb-20">
        <div class="card-box height-100-p pd-20">
            <div id="chart_pie_1" style="height: 560px;"></div>
        </div>
    </div>
</div>


<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script src="/extra-assets/highcharts-6.0.7/highcharts.js"></script>
<script src="/extra-assets/highcharts-6.0.7/highcharts-3d.js"></script>
<script src="/extra-assets/highcharts-6.0.7/highcharts-more.js"></script>

<script>
    (function() {
        const endpoint = "<?= route_to('admin.home.live_stats'); ?>";
        const intervalMs = 5000;
        let isFetching = false;

        const elVotes = document.getElementById('live-total-votes');
        const elDate = document.getElementById('live-updated-date');
        const elTime = document.getElementById('live-updated-time');

        function formatNumber(num) {
            return Number(num || 0).toLocaleString('en-US');
        }

        function formatPercent(num) {
            return Number(num || 0).toFixed(3) + ' %';
        }

        function setText(id, value) {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        }

        async function refreshResults() {
            if (isFetching || document.hidden) return;
            isFetching = true;

            try {
                const response = await fetch(endpoint, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) return;

                const data = await response.json();

                // Resumen general
                if (elVotes && data.total_votes !== undefined) {
                    elVotes.textContent = formatNumber(data.total_votes);
                }
                if (elDate && data.updated_date) {
                    elDate.textContent = data.updated_date;
                }
                if (elTime && data.updated_time) {
                    elTime.textContent = data.updated_time;
                }

                // Filas de candidatos (ordenadas por votos DESC)
                if (Array.isArray(data.candidates)) {
                    data.candidates.forEach((cand, index) => {
                        setText(`cand-${index}-name`, cand.name);
                        setText(`cand-${index}-votes`, formatNumber(cand.votes));
                        setText(`cand-${index}-pct-valid`, formatPercent(cand.pct_valid));
                        setText(`cand-${index}-pct-emitted`, formatPercent(cand.pct_emitted));
                    });
                }

                // Totales de votos válidos, en blanco y emitidos
                setText('valid-votes-total', formatNumber(data.valid_votes));
                setText('valid-votes-pct-valid', formatPercent(data.valid_pct_valid));
                setText('valid-votes-pct-emitted', formatPercent(data.valid_pct_emit));

                setText('blank-votes-total', formatNumber(data.blank_votes));
                setText('blank-votes-pct-emitted', formatPercent(data.blank_pct_emit));

                setText('emitted-votes-total', formatNumber(data.total_votes));
                setText('emitted-votes-pct', formatPercent(data.emitted_pct));

                // Participación
                setText('part-total-attendees', formatNumber(data.total_votes));
                setText('part-attendance-pct', formatPercent(data.attendance_pct));
                setText('part-absent-voters', formatNumber(data.absent_voters));
                setText('part-absenteeism-pct', formatPercent(data.absenteeism_pct));
            } catch (err) {
                console.error('Error al actualizar las estadísticas de los votos.', err);
            } finally {
                isFetching = false;
            }
        }

        // Actualiza al cargar y luego cada 5 segundos
        refreshResults();
        setInterval(refreshResults, intervalMs);
    })();

    (function() {
        const endpoint = "<?= route_to('get-results'); ?>";
        const intervalMs = 5000;

        // Asigna cada color al candidato fijo en tu base de datos
        const candidateColors = {
            1: '#9DBDFF', // Candidato / Lista 1
            2: '#FF9874', // Candidato / Lista 2
            3: '#29ADB2' // Votos en Blanco
        };

        // Función auxiliar por si aparece algún número fuera del mapa
        function getCandidateColor(candidateNumber) {
            return candidateColors[candidateNumber] || '#CCCCCC';
        }

        let barChart = null;
        let pieChart = null;
        let isFetching = false;

        function buildBarSeries(data) {
            return data.map((item, i) => ({
                type: 'column',
                name: item.name,
                data: [parseInt(item.total, 10) || 0],
                color: getCandidateColor(item.candidate_number)
            }));
        }

        function buildPieData(data) {
            return data.map((item, i) => ({
                name: item.name,
                y: parseInt(item.total, 10) || 0,
                selected: i === 0, // Mantiene destacado al primero en votos
                sliced: i === 0,
                color: getCandidateColor(item.candidate_number)
            }));
        }

        function initBarChart(data) {
            barChart = Highcharts.chart('chart_bar_1', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Número de Votos Obtenidos',
                    margin: 30,
                    style: {
                        fontSize: '22px'
                    }
                },
                xAxis: {
                    categories: [''],
                    crosshair: true
                },
                yAxis: {
                    min: 0,
                    title: '',
                    labels: {
                        useHTML: true,
                        style: {
                            fontSize: '13px'
                        }
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:14px">{point.key}</span><table>',
                    pointFormat: '<tr><td style="color:{series.color};padding:0.5em 1em 0.5em 1em; font-size:14px; font-weight: 600;">{series.name}: </td>' +
                        '<td style="padding:0em 1em 0em 1em; text-align:right;"><b>{point.y:.0f}</b></td></tr>',
                    footerFormat: '</table>',
                    shared: false,
                    useHTML: true
                },
                plotOptions: {
                    column: {
                        pointPadding: 0.15,
                        borderWidth: 0
                    }
                },
                series: buildBarSeries(data),
                credits: {
                    enabled: false
                }
            });
        }

        function initPieChart(data) {
            pieChart = Highcharts.chart('chart_pie_1', {
                title: {
                    text: 'Porcentaje de Votos Obtenidos (%)',
                    margin: 30,
                    style: {
                        fontSize: '22px'
                    }
                },
                xAxis: {
                    categories: ['']
                },
                tooltip: {
                    headerFormat: '<span style="color:{point.color}; font-size:14px; font-weight: 600; padding:0.5em 1em 0.5em 1em;">{point.key}</span><table>',
                    pointFormat: '<tr><td style="padding:0.5em 1em 0.5em 1em; font-size:14px; font-weight: 600;">Porcentaje: </td>' +
                        '<td style="padding:0em 1em 0em 1em; text-align:right;"><b>{point.percentage:.3f} %</b></td></tr>',
                    footerFormat: '</table>',
                    shared: false,
                    useHTML: true
                },
                plotOptions: {
                    pie: {
                        size: 300
                    }
                },
                chart: {
                    events: {
                        load: function() {
                            this.series[0].points.forEach(point => {
                                point.update({
                                    dataLabels: {
                                        style: {
                                            width: '140px'
                                        }
                                    }
                                }, false);
                            });
                            this.redraw();
                        }
                    }
                },
                series: [{
                    type: 'pie',
                    allowPointSelect: true,
                    keys: ['name', 'y', 'selected', 'sliced'],
                    data: buildPieData(data),
                    showInLegend: true
                }],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 440
                        },
                        chartOptions: {
                            plotOptions: {
                                pie: {
                                    size: 180,
                                    dataLabels: {
                                        distance: 15
                                    }
                                }
                            }
                        }
                    }]
                },
                credits: {
                    enabled: false
                }
            });
        }

        function syncBarChart(data) {
            if (!barChart) {
                initBarChart(data);
                return;
            }

            // Si cambió la cantidad de series, reconstruye limpio
            if (barChart.series.length !== data.length) {
                barChart.destroy();
                initBarChart(data);
                return;
            }

            data.forEach((item, i) => {
                const val = parseInt(item.total, 10) || 0;
                barChart.series[i].update({
                    name: item.name,
                    data: [val],
                    color: getCandidateColor(item.candidate_number)
                }, false);
            });

            barChart.redraw();
        }

        function syncPieChart(data) {
            if (!pieChart) {
                initPieChart(data);
                return;
            }

            const pieSeries = pieChart.series[0];
            if (!pieSeries || pieSeries.points.length !== data.length) {
                pieChart.destroy();
                initPieChart(data);
                return;
            }

            data.forEach((item, i) => {
                const val = parseInt(item.total, 10) || 0;
                pieSeries.points[i].update({
                    name: item.name,
                    y: val,
                    color: getCandidateColor(item.candidate_number)
                }, false);
            });

            pieChart.redraw();
        }

        async function refreshCharts() {
            if (isFetching || document.hidden) return;
            isFetching = true;

            try {
                const response = await fetch(endpoint, {
                    method: 'GET',
                    cache: 'no-store',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) return;

                const data = await response.json();
                if (!Array.isArray(data)) return;

                syncBarChart(data);
                syncPieChart(data);
            } catch (err) {
                console.error('Error al actualizar los gráficos en vivo:', err);
            } finally {
                isFetching = false;
            }
        }

        $(document).ready(function() {
            refreshCharts();
            setInterval(refreshCharts, intervalMs);
        });
    })();
</script>

<?= $this->endSection() ?>