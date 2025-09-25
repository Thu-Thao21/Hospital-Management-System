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
                                    <th class="align-middle text-center">{{ value.id }}</th>
                                    <td class="align-middle">{{ value.ht_bs }}</td>
                                    <td class="align-middle">{{ value.ht_benhNhan }}</td>
                                    <td class="align-middle text-center">{{ value.ngay_dat_hen }}</td>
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
                                    <td></td>
                                    <td v-if="value.tinh_trang === 3" class="align-middle">
                                        <button class="btn btn-success">Xác nhận</button>
                                        <button class="btn btn-danger ms-2">Huỷ</button>
                                    </td>
                                </tr>

                                <!-- Lịch hẹn đã xác nhận -->
                                <tr class="text-nowrap">
                                    <th class="align-middle text-center">2</th>
                                    <td class="align-middle">Bác sĩ Trần Thị B</td>
                                    <td class="align-middle">Bệnh nhân Lê Thị E</td>
                                    <td class="align-middle text-center">16/01/2024 14:00 - 15:00</td>
                                    <td class="align-middle">Khám chuyên khoa tim mạch</td>
                                    <td class="align-middle text-center">
                                    </td>
                                    <td class="align-middle text-center d-flex">
                                        <button data-bs-toggle="modal" data-bs-target="#donThuocModal"
                                            class="btn btn-info me-2 flex-fill" style="width: 120px;">
                                            Hoàn thành
                                        </button>
                                        <button class="btn btn-danger flex-fill" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" style="width: 120px;">
                                            Hủy
                                        </button>
                                    </td>
                                </tr>

                                <!-- Lịch hẹn đã hủy -->
                                <tr class="text-nowrap">
                                    <th class="align-middle text-center">3</th>
                                    <td class="align-middle">Bác sĩ Lê Văn C</td>
                                    <td class="align-middle">Bệnh nhân Phạm Văn F</td>
                                    <td class="align-middle text-center">17/01/2024 10:00 - 11:00</td>
                                    <td class="align-middle">Khám ngoại khoa</td>
                                    <td class="align-middle text-center">
                                    </td>
                                    <td class="align-middle text-center d-flex">

                                    </td>
                                </tr>

                                <!-- Lịch hẹn hoàn thành -->
                                <tr class="text-nowrap">
                                    <th class="align-middle text-center">4</th>
                                    <td class="align-middle">Bác sĩ Nguyễn Văn A</td>
                                    <td class="align-middle">Bệnh nhân Võ Thị G</td>
                                    <td class="align-middle text-center">18/01/2024 08:00 - 09:00</td>
                                    <td class="align-middle">Khám sản phụ khoa</td>
                                    <td class="align-middle text-center">
                                    </td>
                                    <td class="align-middle text-center d-flex">
                                        <button data-bs-toggle="modal" data-bs-target="#chiTietModal"
                                            class="btn btn-primary me-2 flex-fill" style="width: 120px;">
                                            Chi tiết
                                        </button>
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
                            <select class="form-select">
                                <option value="">-- Chọn bệnh nhân --</option>
                                <option value="1">Bệnh nhân Trần Văn D</option>
                                <option value="2">Bệnh nhân Lê Thị E</option>
                                <option value="3">Bệnh nhân Phạm Văn F</option>
                                <option value="4">Bệnh nhân Võ Thị G</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bác Sĩ</label>
                            <select class="form-select">
                                <option value="">-- Chọn bác sĩ --</option>
                                <option value="1">Bác sĩ Nguyễn Văn A</option>
                                <option value="2">Bác sĩ Trần Thị B</option>
                                <option value="3">Bác sĩ Lê Văn C</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ngày Hẹn</label>
                            <select class="form-select">
                                <option value="">-- Chọn ngày làm việc --</option>
                                <option value="2024-01-20">20/01/2024</option>
                                <option value="2024-01-21">21/01/2024</option>
                                <option value="2024-01-22">22/01/2024</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giờ Hẹn</label>
                            <select class="form-select">
                                <option value="">-- Chọn khung giờ --</option>
                                <option value="09:00">09:00 - 10:00</option>
                                <option value="10:00">10:00 - 11:00</option>
                                <option value="14:00">14:00 - 15:00</option>
                                <option value="15:00">15:00 - 16:00</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Lý Do Khám</label>
                            <textarea class="form-control" rows="3" placeholder="Nhập lý do khám..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Đóng
                    </button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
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
        };
    },
    mounted() {
        this.LoadData()
    },
    methods: {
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
        }
    },
};
</script>

<style scoped></style>