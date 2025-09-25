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
                        <select v-model="searchParams.bac_si_id" @change="search()" class="form-select">
                            <option value="">Tất cả bác sĩ</option>
                            <option v-for="(item, index) in list_bac_si" :key="index" :value="item.id">
                                {{ item.ho_ten }}
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Từ ngày</label>
                        <input v-model="searchParams.tu_ngay" @change="search()" type="date" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Đến ngày</label>
                        <input v-model="searchParams.den_ngay" @change="search()" type="date" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Trạng thái</label>
                        <select v-model="searchParams.tinh_trang" @change="search()" class="form-select">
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
                        <tbody>
                            <template v-for="(item, index) in list_lich_hen" :key="index">
                                <tr class="text-nowrap">
                                    <th class="align-middle text-center">{{ index + 1 }}</th>
                                    <td class="align-middle">{{ item.ten_bac_si }}</td>
                                    <td class="align-middle">{{ item.ten_benh_nhan }}</td>
                                    <td class="align-middle text-center">
                                        {{ item.thoi_gian }}
                                    </td>
                                    <td class="align-middle">{{ item.ly_do_kham }}</td>
                                    <td class="align-middle text-center">
                                        <button v-if="item.tinh_trang === 0" class="btn btn-warning"
                                            style="width: 120px;" @click="Object.assign(tinh_trang, item), xacNhan()">
                                            Chờ xác nhận
                                        </button>

                                        <button v-if="item.tinh_trang === 1" class="btn btn-primary"
                                            style="width: 120px;">
                                            Đã xác nhận
                                        </button>

                                        <button v-if="item.tinh_trang === 2" class="btn btn-danger"
                                            style="width: 120px;">
                                            Đã huỷ
                                        </button>

                                        <button @click="Object.assign(hoan_thanh_lich_hen, item)" data-bs-toggle="modal"
                                            data-bs-target="#donThuocModal" v-if="item.tinh_trang === 3"
                                            class="btn btn-success" style="width: 120px;">
                                            Hoàn thành
                                        </button>
                                    </td>
                                    <td class="align-middle text-center d-flex">
                                        <button v-if="item.tinh_trang === 0" @click="Object.assign(tinh_trang, item)"
                                            data-bs-toggle="modal" data-bs-target="#xacNhanModal"
                                            class="btn btn-success me-2 flex-fill" style="width: 120px;">
                                            Xác nhận
                                        </button>
                                        <button @click="Object.assign(huy_lich_hen, item)" v-if="item.tinh_trang === 0"
                                            class="btn btn-danger flex-fill" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" style="width: 120px;">
                                            Hủy
                                        </button>

                                        <button @click="Object.assign(hoan_thanh_lich_hen, item)"
                                            v-if="item.tinh_trang === 1" data-bs-toggle="modal"
                                            data-bs-target="#donThuocModal" class="btn btn-info me-2 flex-fill"
                                            style="width: 120px;">
                                            Hoàn thành
                                        </button>
                                        <button v-if="item.tinh_trang === 1" @click="Object.assign(huy_lich_hen, item)"
                                            class="btn btn-danger flex-fill" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" style="width: 120px;">
                                            Hủy
                                        </button>
                                        <button @click="Object.assign(chi_tiet_lich_hen, item)"
                                            v-if="item.tinh_trang === 3" data-bs-toggle="modal"
                                            data-bs-target="#chiTietModal" class="btn btn-primary me-2 flex-fill"
                                            style="width: 120px;">
                                            Chi tiết
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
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
                            <select v-model="create_benh_nhan.id_benh_nhan" class="form-select">
                                <option value="">-- Chọn bệnh nhân --</option>
                                <option v-for="(item, index) in list_benh_nhan" :key="index" :value="item.id">
                                    {{ item.ho_ten }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bác Sĩ</label>
                            <select @change="lichLamViec()" v-model="chi_tiet_lich_lam_viec.bac_si_id"
                                class="form-select">
                                <option value="">-- Chọn bác sĩ --</option>
                                <option v-for="(item, index) in list_bac_si" :key="index" :value="item.id">
                                    {{ item.ho_ten }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ngày Hẹn</label>
                            <select @change="gioLamViec()" v-model="chi_tiet_gio_lam_viec.ngay_lam_viec"
                                class="form-select">
                                <option value="">-- Chọn ngày làm việc --</option>
                                <option v-for="(item, index) in list_lich_lam_viec" :key="index"
                                    :value="item.ngay_lam_viec">
                                    {{ item.ngay_lam_viec }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giờ Hẹn</label>
                            <select v-model="create_benh_nhan.gio_lam" class="form-select">
                                <option value="">-- Chọn khung giờ --</option>
                                <option v-for="(item, index) in list_gio_lam_viec" :key="index"
                                    :value="[item.thoi_gian_bat_dau, item.thoi_gian_ket_thuc]">
                                    {{ item.thoi_gian_bat_dau }} - {{ item.thoi_gian_ket_thuc }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Lý Do Khám</label>
                            <textarea v-model="create_benh_nhan.ly_do_kham" class="form-control" rows="3"
                                placeholder="Nhập lý do khám..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button @click="themMoi()" type="button" class="btn btn-primary" data-bs-dismiss="modal">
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
                        Bạn có chắc chắn muốn xác nhận lịch hẹn với bệnh nhân {{ tinh_trang.ten_benh_nhan }} này không?
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button @click="xacNhan()" type="button" class="btn btn-success" data-bs-dismiss="modal">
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
                            <textarea v-model="hoan_thanh_lich_hen.don_thuoc" class="form-control" rows="4"
                                placeholder="Nhập đơn thuốc..."></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Chẩn Đoán</label>
                            <textarea v-model="hoan_thanh_lich_hen.chuan_doan" class="form-control" rows="3"
                                placeholder="Nhập chẩn đoán..."></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Ghi Chú</label>
                            <textarea v-model="hoan_thanh_lich_hen.ghi_chu" class="form-control" rows="3"
                                placeholder="Nhập ghi chú..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button @click="hoanThanh()" type="button" class="btn btn-primary" data-bs-dismiss="modal">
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
                                    <div class="fw-semibold">Bệnh nhân {{ chi_tiet_lich_hen.ten_benh_nhan }}</div>
                                    <div class="small text-muted">ID: {{ chi_tiet_lich_hen.id_benh_nhan }}</div>
                                    <div class="small text-muted">SĐT: {{ chi_tiet_lich_hen.sdt_benh_nhan }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6 class="card-title mb-2">Bác sĩ phụ trách</h6>
                                    <div class="fw-semibold">{{ chi_tiet_lich_hen.ten_bac_si }}</div>
                                    <div class="small text-muted">SĐT: {{ chi_tiet_lich_hen.sdt_bac_si }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title mb-3">Thông tin lịch hẹn</h6>
                            <dl class="row mb-0">
                                <dt class="col-sm-4 text-muted">Thời gian</dt>
                                <dd class="col-sm-8">{{ chi_tiet_lich_hen.thoi_gian }}</dd>

                                <dt class="col-sm-4 text-muted">Ngày hẹn (đặt)</dt>
                                <dd class="col-sm-8">{{ chi_tiet_lich_hen.ngay_dat_hen }}</dd>

                                <dt class="col-sm-4 text-muted">Lý do khám</dt>
                                <dd class="col-sm-8">{{ chi_tiet_lich_hen.ly_do_kham }}</dd>

                                <dt class="col-sm-4 text-muted">Chẩn đoán</dt>
                                <dd class="col-sm-8">{{ chi_tiet_lich_hen.chuan_doan }}</dd>

                                <dt class="col-sm-4 text-muted">Đơn thuốc</dt>
                                <dd class="col-sm-8">{{ chi_tiet_lich_hen.don_thuoc }}</dd>

                                <dt class="col-sm-4 text-muted">Ghi chú</dt>
                                <dd class="col-sm-8">{{ chi_tiet_lich_hen.ghi_chu }}</dd>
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
                        Bạn có chắc chắn muốn hủy lịch hẹn của bênh nhân <b>{{ huy_lich_hen.ten_benh_nhan }}</b> này
                        không?
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" @click="huy()">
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
            list_bac_si: [],
            list_benh_nhan: [],
            list_lich_hen: [],
            chi_tiet_lich_hen: {},
            searchParams: {
                bac_si_id: '',
                tu_ngay: '',
                den_ngay: '',
                tinh_trang: '',
            },
            list_lich_lam_viec: [],
            chi_tiet_lich_lam_viec: {
                bac_si_id: '',
                ngay_lam_viec: '',
            },
            list_gio_lam_viec: [],
            chi_tiet_gio_lam_viec: {
                bac_si_id: '',
                ngay_lam_viec: '',
            },
            create_benh_nhan: {},
            tinh_trang: {},
            item: {
                tinh_trang: 0
            },

            hoan_thanh_lich_hen: {
                id: '',
                chuan_doan: '',
                don_thuoc: '',
                ghi_chu: '',
            },
            huy_lich_hen: {
                id_lich_hen: '',
                tinh_trang: 2,
            },
        };
    },
    mounted() {
        this.getData();
    },
    methods: {
        getData() {
            baseRequestAdmin
                .get('admin/lich-hen/data')
                .then((response) => {
                    this.list_lich_hen = response.data.data;
                    this.list_bac_si = response.data.bac_si;
                    this.list_benh_nhan = response.data.benh_nhan;
                })
                .catch((error) => {
                    console.error('Error fetching appointments:', error);
                });
        },

        search() {
            baseRequestAdmin
                .post('admin/lich-hen/tim-kiem', this.searchParams)
                .then((response) => {
                    this.list_lich_hen = response.data.data;
                })
                .catch((error) => {
                });
        },

        lichLamViec() {
            baseRequestAdmin
                .post('admin/lich-lam-viec/data/' + this.chi_tiet_lich_lam_viec.bac_si_id, this.chi_tiet_lich_lam_viec)
                .then((response) => {
                    this.list_lich_lam_viec = response.data.data;
                })
                .catch((error) => {
                    console.error('Error fetching work schedules:', error);
                });
        },

        gioLamViec() {
            baseRequestAdmin
                .post('admin/gio-lam-viec/data/' + this.chi_tiet_lich_lam_viec.bac_si_id, this.chi_tiet_gio_lam_viec)
                .then((response) => {
                    this.list_gio_lam_viec = response.data.data;
                })
                .catch((error) => {
                    console.error('Error fetching work schedules:', error);
                });
        },

        themMoi() {
            this.create_benh_nhan.bac_si_id = this.chi_tiet_lich_lam_viec.bac_si_id;
            this.create_benh_nhan.ngay_dat_hen = this.chi_tiet_gio_lam_viec.ngay_lam_viec;
            baseRequestAdmin
                .post('admin/lich-hen/create', this.create_benh_nhan)
                .then((response) => {
                    this.getData();
                })
                .catch((error) => {
                    console.error('Error adding new appointment:', error);
                });
        },
        xacNhan() {
            baseRequestAdmin
                .post('admin/lich-hen/xac-nhan', this.tinh_trang)
                .then((response) => {
                    if (response.data.status) {
                        this.getData();
                        this.$toast.success('Xác nhận lịch hẹn thành công!');
                    } else {
                        this.$toast.error('Xác nhận lịch hẹn thất bại!');
                    }
                })
                .catch((error) => {
                    console.error('Error confirming appointment:', error);
                });
        },

        hoanThanh() {
            baseRequestAdmin
                .post('admin/lich-hen/hoan-thanh', this.hoan_thanh_lich_hen)
                .then((response) => {
                    if (response.data.status) {
                        this.getData();
                        this.$toast.success('Hoàn thành lịch hẹn thành công!');
                    } else {
                        this.$toast.error('Hoàn thành lịch hẹn thất bại!');
                    }
                })
                .catch((error) => {
                });
        },

        huy() {
            baseRequestAdmin
                .post('admin/lich-hen/huy', this.huy_lich_hen)
                .then((response) => {
                    if (response.data.status) {
                        this.getData();
                        this.$toast.success('Hủy lịch hẹn thành công!');
                    } else {
                        this.$toast.error('Hủy lịch hẹn thất bại!');
                    }
                })
                .catch((error) => {
                    console.error('Error canceling appointment:', error);
                });
        },
        ThayDoiTinhTrang(item) {
            this.tinh_trang = item;
        },

    },
};
</script>

<style scoped></style>