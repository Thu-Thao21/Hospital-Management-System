<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card radius-10 border-top border-0 border-3 border-info">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mt-2">Danh Sách Bệnh Nhân</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="position-relative search-bar-box input-group w-100">
                                <input type="text" class="form-control search-control"
                                    placeholder="Tìm kiếm theo tên, số điện thoại...">
                                <span class="position-absolute top-50 search-show translate-middle-y">
                                </span>
                                <button class="btn btn-primary">
                                    <i class='bx bx-search me-1'></i>Tìm Kiếm
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-primary text-white">
                                    <th>#</th>
                                    <th>Họ Tên</th>
                                    <th>Số Điện Thoại</th>
                                    <th>Ngày Đặt Hẹn</th>
                                    <th>Email</th>
                                    <th>Ngày Sinh</th>
                                    <th>Giới Tính</th>
                                    <th>Tình trạng</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(value, index) in list_benh_nhan" :key="index">
                                    <tr class="align-middle">
                                        <td class="text-center">{{ index + 1 }}</td>
                                        <td>{{ value.ho_ten }}</td>
                                        <td class="text-center">{{ value.so_dien_thoai }}</td>
                                        <td class="text-center">{{ value.ngay_dat_hen }}</td>
                                        <td class="text-center">{{ value.email }}</td>
                                        <td class="text-center">{{ value.ngay_sinh }}</td>
                                        <td class="text-center">
                                            <span v-if="value.gioi_tinh == 0">Nữ</span>
                                            <span v-else>Nam</span>
                                        </td>
                                        <td  class="text-center">
                                            <button v-if="value.tinh_trang == 0" class="btn btn-success">
                                                Đã hoàn thành
                                            </button>
                                            <button v-else-if="value.tinh_trang == 1" class="btn btn-warning">
                                                Chờ xác nhận
                                            </button>
                                            <button v-else-if="value.tinh_trang == 2" class="btn btn-info">
                                                Đã xác nhận
                                            </button>
                                            <button v-else class="btn btn-danger">
                                                Đã huỷ
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            <div @click="in4_bn = value"  data-bs-toggle="modal" data-bs-target="#hoSoBenhAnModal" class="btn btn-primary me-2">Hồ sơ</div>
                                            <div  data-bs-toggle="modal" data-bs-target="#lichSuKhamModal" class="btn btn-secondary">Lịch sử</div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Hồ Sơ Bệnh Án -->
    <div class="modal fade" id="hoSoBenhAnModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title text-white">Hồ Sơ Bệnh Án {{in4_bn.ho_ten}}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Họ Tên:</label>
                            <div>{{ in4_bn.ho_ten }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Số Điện Thoại:</label>
                            <div>{{ in4_bn.so_dien_thoai }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Email:</label>
                            <div>{{ in4_bn.email }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Ngày Sinh:</label>
                            <div>{{ in4_bn.ngay_sinh }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Giới Tính:</label>
                            <div>
                                <span v-if="in4_bn.gioi_tinh == 0">Nữ</span>
                                <span v-else>Nam</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold">Địa Chỉ:</label>
                            <div>{{ in4_bn.dia_chi }}</div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="fw-bold">Tiền Sử Bệnh:</label>
                            <div>Không</div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="fw-bold">Dị Ứng:</label>
                            <div>Không</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Lịch Sử Khám -->
    <div class="modal fade" id="lichSuKhamModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white">Lịch Sử Khám Bệnh</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-light">
                                    <th>#</th>
                                    <th>Ngày Khám</th>
                                    <th>Triệu Chứng</th>
                                    <th>Chẩn Đoán</th>
                                    <th>Đơn Thuốc</th>
                                    <th>Lời Dặn</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="align-middle">
                                    <td class="text-center">1</td>
                                    <td class="text-center">2025-01-01</td>
                                    <td>Sốt cao</td>
                                    <td>Sốt cao</td>
                                    <td>Paracetamol 500mg</td>
                                    <td>Ghi chú</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import baseRequestBacsi from '../../../core/baseRequestBacsi';
import Hosobenhnhan from '../../Admin/benhnhan/hosobenhnhan.vue';

export default {
    data() {
        return {
            list_benh_nhan: [],
            lich_su_kham  : {},
            in4_bn        : {},
        }
    },
    mounted() {
        this.LoadData()
    },
    methods: {
        LoadData() {
            baseRequestBacsi
                .get('bac-si/benh-nhan/data')
                .then(response => {
                    if (response.data.status) {
                        this.list_benh_nhan = response.data.data;
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v) => {
                        this.$toast.error(v[0]);
                    });
                });
        },
        LichSubenhnhan(){
            baseRequestBacsi
                .get('/benh-nhan/lich-su-kham', this.lich_su_kham)
                .then(response => {
                    if (response.data.status) {
                        this.lich_su_kham = response.data.data;
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v) => {
                        this.$toast.error(v[0]);
                    });
                });
        }
    }
}
</script>

<style></style>