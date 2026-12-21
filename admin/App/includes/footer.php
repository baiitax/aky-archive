        </div> <!-- End of container-fluid -->
      </div> <!-- End of page-wrapper -->
    </div> <!-- End of main-wrapper -->

    <!-- REQUIRED SCRIPTS -->
    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/apexcharts/dist/apexcharts.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="../assets/libs/tinymce/tinymce.min.js"></script>




    <!-- Custom Chart Initialization -->
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // --- PHP data to JS ---
        const projectTitles = <?= json_encode($project_titles ?? []) ?>;
        const projectViews = <?= json_encode($project_views ?? []) ?>;
        const newsTitles = <?= json_encode($news_titles ?? []) ?>;
        const newsViews = <?= json_encode($news_views ?? []) ?>;
        const meetingTitles = <?= json_encode($meeting_titles ?? []) ?>;
        const meetingViews = <?= json_encode($meeting_views ?? []) ?>;
        const contentCreationData = <?= json_encode($content_creation_data ?? ['dates' => [], 'news' => [], 'projects' => [], 'meetings' => []]) ?>;

        // --- Common options for the horizontal bar charts ---
        const commonBarChartOptions = {
            chart: {
                type: 'bar',
                height: 350,
                toolbar: {
                    show: false
                },
                foreColor: '#adb0bb'
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    barHeight: '45%',
                    borderRadius: 4,
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: [], // will be set per chart
                labels: {
                    style: {
                        fontSize: '12px'
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '12px'
                    },
                    formatter: function (value) {
                        // Truncate long labels
                        if (typeof value === 'string' && value.length > 20) {
                            return value.substr(0, 20) + '...';
                        }
                        return value;
                    }
                }
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + " views"
                    }
                },
                theme: 'dark'
            },
            grid: {
                borderColor: '#e7e7e7',
                strokeDashArray: 4,
            },
            legend: {
                show: false
            }
        };

        // --- Trending Projects Chart ---
        if (document.getElementById('projectsChart') && projectTitles.length > 0) {
            let projectsChartOptions = JSON.parse(JSON.stringify(commonBarChartOptions));
            projectsChartOptions.series = [{ name: 'Views', data: projectViews }];
            projectsChartOptions.xaxis.categories = projectTitles;
            projectsChartOptions.colors = ['#5D87FF'];

            var projectsChart = new ApexCharts(document.querySelector("#projectsChart"), projectsChartOptions);
            projectsChart.render();
        }

        // --- Trending News Chart ---
        if (document.getElementById('newsChart') && newsTitles.length > 0) {
            let newsChartOptions = JSON.parse(JSON.stringify(commonBarChartOptions));
            newsChartOptions.series = [{ name: 'Views', data: newsViews }];
            newsChartOptions.xaxis.categories = newsTitles;
            newsChartOptions.colors = ['#49BEFF'];

            var newsChart = new ApexCharts(document.querySelector("#newsChart"), newsChartOptions);
            newsChart.render();
        }

        // --- Trending Meetings Chart ---
        if (document.getElementById('meetingsChart') && meetingTitles.length > 0) {
            let meetingsChartOptions = JSON.parse(JSON.stringify(commonBarChartOptions));
            meetingsChartOptions.series = [{ name: 'Views', data: meetingViews }];
            meetingsChartOptions.xaxis.categories = meetingTitles;
            meetingsChartOptions.colors = ['#FFAE1F'];

            var meetingsChart = new ApexCharts(document.querySelector("#meetingsChart"), meetingsChartOptions);
            meetingsChart.render();
        }

        // --- Site Activity / Content Creation Chart ---
        if (document.getElementById('contentCreationChart') && contentCreationData.dates.length > 0) {
            var contentCreationOptions = {
                series: [
                    { name: "News Articles", data: contentCreationData.news },
                    { name: "Projects", data: contentCreationData.projects },
                    { name: "Council Meetings", data: contentCreationData.meetings }
                ],
                chart: {
                    type: 'bar',
                    height: 350,
                    stacked: true,
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    foreColor: '#adb0bb'
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        borderRadius: 4,
                    },
                },
                xaxis: {
                    type: 'category',
                    categories: contentCreationData.dates,
                    labels: {
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    offsetY: -10
                },
                fill: {
                    opacity: 1
                },
                grid: {
                    borderColor: '#e7e7e7',
                    strokeDashArray: 4,
                },
                colors: ['#5D87FF', '#49BEFF', '#FFAE1F'],
                tooltip: {
                    theme: 'dark'
                }
            };

            var contentCreationChart = new ApexCharts(document.querySelector("#contentCreationChart"), contentCreationOptions);
            contentCreationChart.render();
        }
    });
    </script>

  </body>
</html>