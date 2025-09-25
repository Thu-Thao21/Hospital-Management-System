<template>
    <div class="row justify-content-center">
        <div class="card shadow-sm">
            <div class="card-header text-white">
                <div class="row">
                    <div class="col text-center">
                        <h5><b>THỐNG KÊ LỊCH HẸN THEO CHUYÊN KHOA</b></h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-1 text-end">
                        <p class="mt-2">Từ Ngày:</p>
                    </div>
                    <div class="col-lg-3">
                        <input v-model="analytic.date_begin" type="date" class="form-control">
                    </div>
                    <div class="col-lg-1 text-end">
                        <p class="mt-2">Đến Ngày:</p>
                    </div>
                    <div class="col-lg-3">
                        <input v-model="analytic.date_end" type="date" class="form-control">
                    </div>
                    <div class="col-lg-2">
                        <button @click="ThongKe()" class="btn btn-primary">Thống Kê</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div v-if="is_ket_qua == true" class="row justify-content-center">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="table-respnsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle">#</th>
                                    <th class="text-center align-middle">Chuyên Khoa</th>
                                    <th class="text-center align-middle">Số lượng lịch hẹn</th>
                                </tr>
                            </thead>
                            <tbody v-for="(value, index) in data_thong_ke" :key="index">
                                <tr>
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ value.ten_chuyen_khoa }}</td>
                                    <td class="text-center">{{ value.so_luong }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="w-100 text-center text-muted py-5" style="min-height: 320px;">
                        <Bar id="my-chart-id" :options="chartOptions" :data="chartData" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Bar } from 'vue-chartjs'
import { Chart as ChartJS, Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale } from 'chart.js'
ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale)
import baseRequestAdmin from '../../../core/baseRequestAdmin';
export default {
    components: { Bar },
    data() {
        return {
            analytic: {
                date_begin: null,
                date_end: null
            },
            data_thong_ke: [],
            is_ket_qua: false,

            chartData: {
                labels: ['January', 'February', 'March'],
                datasets: [{ labels:'Số lượng lịch hẹn',data: [40, 20, 12] }] 
            },
            chartOptions: {
                responsive: true
            }
        }
    },
    mounted() {
    },
    methods: {
        ThongKe() {
            baseRequestAdmin.post('admin/thong-ke/lich-hen-chuyen-khoa', this.analytic)
                .then((res) => {
                    if (res.data.status) {
                        this.data_thong_ke = res.data.data;
                        this.is_ket_qua = true;
                        this.chartData = res.data.chartData
                    } else {
                        this.$toast.error(res.data.message);
                    }
                })
                .catch((err) => {
                    const listErr = err.response.data.errors;
                    Object.values(listErr).forEach((error) => {
                        this.$toast.error(error[0]);
                    });
                    this.is_ket_qua = false;
                });
        }
    },
}
</script>
<style></style>