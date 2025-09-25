<template>
    <div class="row">
        <div class="col-lg-12">
            <div class="card radius-10 border-top border-0 border-3 border-info">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="mt-2">QUẢN LÝ LỊCH HẸN</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        Thêm lịch hẹn
                    </button>
                </div>
                <div class="row mb-2 mt-2 px-3">
                    <div class="col-md-3">
                        <label class="form-label">Bác sĩ</label>
                        <select class="form-select">
                            <option value="">Tất cả bác sĩ</option>
                            <option value="1">Bác sĩ Nguyễn Văn A</option>
                            <option value="2">Bác sĩ Trần Thị B</option>
                            <option value="3">Bác sĩ Lê Văn C</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Từ ngày</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Đến ngày</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Trạng thái</label>
                        <select class="form-select">
                            <option value="">Tất cả trạng thái</option>
                            <option value="0">Chờ xác nhận</option>
                            <option value="1">Đã xác nhận</option>
                            <option value="2">Đã huỷ</option>
                            <option value="3">Hoàn thành</option>
                        </select>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="bg-primary text-light text-nowrap">
                                <th class="text-center">#</th>
                                <th class="text-center">Bác Sĩ</th>
                                <th class="text-center">Bệnh Nhân</th>
                                <th class="text-center">Thời Gian</th>
                                <th class="text-center">Lý Do Khám</th>
                                <th class="text-center">Trạng Thái</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <template v-for="(value, index) in list_lichHen" :key="index">
                            <tbody>
                                <!-- Lịch hẹn chờ xác nhận -->
                                <tr class="text-nowrap">
                                    <th class="align-middle text-center">{{ index + 1 }}</th>
                                    <td class="align-middle">{{ value.ht_bs }}</td>
                                    <td class="align-middle">{{ value.ht_benhNhan }}</td>
                                    <td class="align-middle text-center">{{ value.ngay_dat_hen }} {{ value.thoi_gian_bat_dau }} - {{ value.thoi_gian_ket_thuc }}</td>
                                    <td class="align-middle">{{ value.ly_do_kham }}</td>
                                    <td class="align-middle text-center d-flex">
                                        <button v-if="value.tinh_trang == 0" class="btn btn-warning"
                                            style="width: 120px;">Chờ
                                            xác nhận</button>
                                        <button v-if="value.tinh_trang == 1" class="btn btn-primary"
                                            style="width: 120px;">Đã xác nhận</button>
                                        <button v-if="value.tinh_trang == 2" class="btn btn-danger"
                                            style="width: 120px;">Đã huỷ</button>

                                        <button v-if="value.tinh_trang == 3" class="btn btn-success"
                                            style="width: 120px;">Hoàn thành</button>

                                    </td>
                                    <td v-if="value.tinh_trang === 0" class="align-middle">
                                        <button class="btn btn-success">Xác nhận</button>
                                        <button class="btn btn-danger ms-2">Huỷ</button>
                                    </td>
                                    <td v-if="value.tinh_trang === 1" class="align-middle">
                                        <button class="btn btn-info">Hoàn Thành</button>
                                        <button class="btn btn-danger ms-2">Huỷ</button>
                                    </td>
                                    <td v-if="value.tinh_trang === 3" class="align-middle">
                                        <button data-bs-toggle="modal" data-bs-target="#chiTietModal"
                                            class="btn btn-primary">Chi Tiết</button>
                                    </td>
                                </tr>
                            </tbody>
                        </template>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Thêm Mới -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm Lịch Hẹn</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bệnh Nhân</label>
                            <select v-model="create_LH.id_benh_nhan" class="form-select">
                                <option value="">-- Chọn bệnh nhân --</option>
                                <option v-for="(value, index) in list_lichHen" :key="index">{{ value.ht_benhNhan }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bác Sĩ</label>
                            <select v-model="create_LH.id_bac_si" @change="getLichHen()" class="form-select">
                                <option value="">-- Chọn bác sĩ --</option>
                                <option v-for="(value, index) in list_lichHen" :value="value.id_bac_si" :key="index">{{ value.ht_bs }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ngày Hẹn</label>
                            <select v-model="create_LH.ngay_dat_hen" class="form-select">
                                <option value="">-- Chọn ngày làm việc --</option>
                                <!-- <option v-for="(value, index) in list_lichHen" :key="index">{{ value.ngay_dat_hen }}
                                </option> -->
                                <option v-for="(v, i) in lich_lam_viec" :key="i" :value="v.ngay_lam_viec">{{ v.ngay_lam_viec }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giờ Hẹn</label>
                            <select v-model="create_LH.thoi_gian_bat_dau" class="form-select">
                                <option value="">-- Chọn khung giờ --</option>
                                <!-- <option v-for="(value, index) in list_lichHen" :key="index"
                                    :value="{ bat_dau: value.thoi_gian_bat_dau, ket_thuc: value.thoi_gian_ket_thuc }">
                                    {{ formatTime(value.thoi_gian_bat_dau) }} - {{
                                        formatTime(value.thoi_gian_ket_thuc) }}
                                </option> -->
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Lý Do Khám</label>
                            <textarea v-model="create_LH.ghi_chu" class="form-control" rows="3"
                                placeholder="Nhập lý do khám..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button v-on:click="ThemMoi()" type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        Thêm mới
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Xác Nhận Lịch Hẹn -->
    <div class="modal fade" id="xacNhanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xác Nhận Lịch Hẹn</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning" role="alert">
                        Bạn có chắc chắn muốn xác nhận lịch hẹn này không?
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">
                        Xác nhận
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Kê Đơn Thuốc -->
    <div class="modal fade" id="donThuocModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kê Đơn Thuốc</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Đơn Thuốc</label>
                            <textarea class="form-control" rows="4" placeholder="Nhập đơn thuốc..."></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Chẩn Đoán</label>
                            <textarea class="form-control" rows="3" placeholder="Nhập chẩn đoán..."></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Ghi Chú</label>
                            <textarea class="form-control" rows="3" placeholder="Nhập ghi chú..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        Hoàn thành
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Chi Tiết Lịch Hẹn -->
    <div class="modal fade" id="chiTietModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chi Tiết Lịch Hẹn</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title mb-2">Bệnh nhân</h6>
                                    <div class="fw-semibold">Bệnh nhân Võ Thị G</div>
                                    <div class="small text-muted">ID: BN004</div>
                                    <div class="small text-muted">SĐT: 0123456789</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title mb-2">Bác sĩ phụ trách</h6>
                                    <div class="fw-semibold">Bác sĩ Nguyễn Văn A</div>
                                    <div class="small text-muted">SĐT: 0987654321</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title mb-3">Thông tin lịch hẹn</h6>
                            <dl class="row mb-0">
                                <dt class="col-sm-4 text-muted">Thời gian</dt>
                                <dd class="col-sm-8">18/01/2024 08:00 - 09:00</dd>

                                <dt class="col-sm-4 text-muted">Ngày hẹn (đặt)</dt>
                                <dd class="col-sm-8">18/01/2024</dd>

                                <dt class="col-sm-4 text-muted">Lý do khám</dt>
                                <dd class="col-sm-8">Khám sản phụ khoa</dd>

                                <dt class="col-sm-4 text-muted">Chẩn đoán</dt>
                                <dd class="col-sm-8">Thai kỳ khỏe mạnh, tuần thứ 12</dd>

                                <dt class="col-sm-4 text-muted">Đơn thuốc</dt>
                                <dd class="col-sm-8">Acid folic, sắt, canxi</dd>

                                <dt class="col-sm-4 text-muted">Ghi chú</dt>
                                <dd class="col-sm-8">Tái khám sau 4 tuần, siêu âm định kỳ</dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hủy -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hủy Lịch Hẹn</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger" role="alert">
                        Bạn có chắc chắn muốn hủy lịch hẹn này không?
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Xác nhận
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import baseRequestAdmin from '../../../core/baseRequestAdmin';

export default {
    name: 'QuanLyLichHen',
    data() {
        return {
            list_lichHen: [],
            create_LH: {
                'id_benh_nhan': '',
                'id_bac_si': '',
                'ngay_dat_hen': '',
                'thoi_gian_bat_dau': '',
                'thoi_gian_ket_thuc': '',
                'ly_do_kham': ''
            },
            lich_lam_viec: {}
        };
    },
    mounted() {
        this.LoadData()
    },
    methods: {
        // formatTime(dateTime) {
        //     if (!dateTime) return '';
        //     return new Date(dateTime).toLocaleTimeString('vi-VN', {
        //         hour: '2-digit',
        //         minute: '2-digit'
        //     });
        // },

        getLichHen() {
            console.log(this.create_LH.id_bac_si);
            baseRequestAdmin
                .post('admin/lich-lam-viec/data/' + this.create_LH.id_bac_si, this.create_LH)
                .then(response => {
                    if (response.data.status) {
                        this.lich_lam_viec = response.data.data;
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v) => {
                        this.$toast.error(v[0]);
                    });
                });
        },
        LoadData() {
            baseRequestAdmin
                .get('admin/lich-hen/data')
                .then(response => {
                    if (response.data.status) {
                        this.list_lichHen = response.data.data;
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v) => {
                        this.$toast.error(v[0]);
                    });
                });
        },
        ThemMoi() {
            baseRequestAdmin
                .post('admin/lich-hen/create', this.create_LH)
                .then(response => {
                    if (response.data.status) {
                        this.create_LH = response.data.data;
                        this.LoadData();
                    }
                })
                .catch((res) => {
                    const list = Object.values(res.response.data.errors);
                    list.forEach((v) => {
                        this.$toast.error(v[0]);
                    });
                });
        }
    },
};
</script>

<style scoped></style>