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
    <div v-if="is_ket_qua == false" class="row justify-content-center">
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
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center align-middle py-5 text-muted">
                                        <i class="bx bx-info-circle fs-1 mb-3 d-block"></i>
                                        <p class="mb-0">Chưa có dữ liệu thống kê</p>
                                        <small>Đây là giao diện tĩnh demo</small>
                                    </td>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import baseRequestAdmin from '../../../core/baseRequestAdmin';
export default {
    data() {
        return {
            analytic: {
                date_begin: null,
                date_end: null
            },
            data_thong_ke: [],
            is_ket_qua   : false,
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