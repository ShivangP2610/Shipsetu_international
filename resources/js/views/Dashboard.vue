<template>
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3" style="text-align: justify;">Dashboard</h3>
                </div>
                <div class="ms-md-auto py-2 py-md-0">
                    <!-- <a href="#" class="btn btn-label-info btn-round me-2">Manage</a>
                <a href="#" class="btn btn-primary btn-round">Add Customer</a> -->
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-primary bubble-shadow-small">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">All Order</p>
                                        <h4 class="card-title">{{ this.allorder }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-info bubble-shadow-small">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Booked Order</p>
                                        <h4 class="card-title">{{ this.bookorder }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-success bubble-shadow-small">
                                        <i class="fas fa-luggage-cart"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Cancel Order</p>
                                        <h4 class="card-title">{{ this.cancelorder }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                        <i class="far fa-check-circle"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                    <div class="numbers">
                                        <p class="card-category">Today Order</p>
                                        <h4 class="card-title">{{ this.todayorder }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Pie Chart</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="pieChart" style="height:300px; width:300px"></canvas>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Bar Chart</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="barChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</template>
<script>
import axios from 'axios';

export default {
    name: "DashboardComp",
    data() {
        return {
            allorder: '10',
            bookorder: '8',
            cancelorder: '2',
            todayorder: '5',
            cancelorderper: '',
            bookorderper: '',
            todayorderper: '',
            monthstotal:{
                apr:'',
                may:'',
                jun:'',
                jul:'',
                auh:'',
                sep:'',
                oct:'',
                nov:'',
                dec:'',
                jan:'',
                feb:'',
                mar:'',
                financialyear:''
            }
        }
    },
    mounted() {
        this.orderdata();
        this.monthorderdata();

    },
    methods: {
        async orderdata() {
            try {
                let result = await axios.get('order-count');
                if (result.data.status) {
                    let datmain = result.data.data;
                    this.allorder = datmain.allorder
                    this.bookorder = datmain.booked
                    this.cancelorder = datmain.canceled
                    this.todayorder = datmain.today
                    this.bookorderper = datmain.bookper
                    this.cancelorderper = datmain.cancelper
                    this.todayorderper = datmain.todayper

                    this.chartdata();
                }
            } catch (error) {
                console.log("Error Is : ", error);
            }
        },
        chartdata() {
            const ctx = document.getElementById("pieChart").getContext("2d");
            new Chart(ctx, {
                type: "pie",
                data: {
                    labels: ["Booked", "Cancel", "Today"],
                    datasets: [
                        {
                            data: [
                                this.bookorderper,
                                this.cancelorderper,
                                this.todayorderper
                            ],
                            backgroundColor: ["#1d7af3", "#f3545d", "#fdaf4b"],
                            borderWidth: 0,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        position: "bottom",
                        labels: {
                            fontColor: "rgb(154, 154, 154)",
                            fontSize: 14,
                            usePointStyle: true,
                            padding: 20,
                        },
                    },
                    pieceLabel: {
                        render: "percentage",
                        fontColor: "white",
                        fontSize: 18,
                    },
                    tooltips: false,
                    layout: {
                        padding: {
                            left: 20,
                            right: 20,
                            top: 20,
                            bottom: 20,
                        },
                    },
                },
            });
        },

        // month orderdata
        async monthorderdata(){
            try{
                let result = await  axios.get('order-count-month');
                if(result.data.status){
                    let datamain = result.data.data;
                    this.monthstotal.apr = datamain.apr
                    this.monthstotal.may = datamain.may
                    this.monthstotal.jun = datamain.jun
                    this.monthstotal.jul = datamain.jul
                    this.monthstotal.aug = datamain.aug
                    this.monthstotal.sep = datamain.sep
                    this.monthstotal.oct = datamain.oct
                    this.monthstotal.nov = datamain.nov
                    this.monthstotal.dec = datamain.dec
                    this.monthstotal.jan = datamain.jan
                    this.monthstotal.feb = datamain.feb
                    this.monthstotal.mar = datamain.mar
                    this.monthstotal.financialyear = datamain.finalcialyear

                    this.barchat();
                }
            }catch(error){
                console.log("Error is : ",error)
            }
        },
        barchat(){
            const ctx = document.getElementById("barChart").getContext("2d");
            new Chart(ctx, {
                type: "bar",
                data: {
                labels: [
                    "Apr",
                    "May",
                    "Jun",
                    "Jul",
                    "Aug",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dec",
                    "Jan",
                    "Feb",
                    "Mar"
                ],
                datasets: [
                    {
                    label: this.monthstotal.financialyear,
                    backgroundColor: "rgb(23, 125, 255)",
                    borderColor: "rgb(23, 125, 255)",
                    data: [
                        this.monthstotal.apr,
                        this.monthstotal.may,
                        this.monthstotal.jun,
                        this.monthstotal.jul,
                        this.monthstotal.aug,
                        this.monthstotal.sep,
                        this.monthstotal.oct,
                        this.monthstotal.nov,
                        this.monthstotal.dec,
                        this.monthstotal.jan,
                        this.monthstotal.feb,
                        this.monthstotal.mar
                    ],
                    },
                ],
                },
                options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [
                    {
                        ticks: {
                        beginAtZero: true,
                        },
                    },
                    ],
                },
                },
            });
        }
    }
}

</script>
<style></style>
