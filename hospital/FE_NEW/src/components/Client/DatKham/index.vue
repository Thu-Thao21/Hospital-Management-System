<template>
    <div class="row p-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="container">
                        <!-- Progress Steps -->
                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="position-relative m-4">
                                    <div class="progress" style="height: 4px;">
                                        <div class="progress-bar bg-primary" role="progressbar"
                                            :style="{ width: progressWidth + '%' }" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div v-for="(step, index) in steps" :key="index"
                                        class="position-absolute top-0 translate-middle d-flex align-items-center justify-content-center rounded-circle border border-3 border-white"
                                        :class="getStepClass(index + 1)"
                                        :style="{ left: (index * 33.33) + '%', width: '50px', height: '50px' }">
                                        <i :class="step.icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <!-- Step 1: Choose Specialty & Doctor -->
                                        <div v-show="currentStep === 1">
                                            <h4 class="fw-bold mb-4">
                                                <i class="fa-solid fa-stethoscope text-primary me-2"></i>
                                                Bước 1: Chọn chuyên khoa và bác sĩ
                                            </h4>

                                            <div class="mb-4">
                                                <label class="form-label fw-semibold">
                                                    Chọn chuyên khoa <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-select form-select-lg" v-model="selectedSpecialty">
                                                    <option value="">-- Chọn chuyên khoa --</option>
                                                    <option value="1">Tim mạch</option>
                                                    <option value="2">Nội tổng quát</option>
                                                    <option value="3">Nhi khoa</option>
                                                </select>
                                            </div>

                                            <div class="mb-4" v-if="selectedSpecialty">
                                                <label class="form-label fw-semibold">
                                                    Chọn bác sĩ <span class="text-danger">*</span>
                                                </label>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3" v-for="doctor in doctors" :key="doctor.id">
                                                        <div class="card h-100 shadow-sm"
                                                            :class="{ 'border-primary border-3': selectedDoctor === doctor.id }"
                                                            @click="selectDoctor(doctor.id)"
                                                            style="cursor: pointer; transition: all 0.2s;">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0">
                                                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                                                            style="width: 60px; height: 60px;">
                                                                            <i class="fas fa-user-md text-primary fs-4"></i>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ms-3">
                                                                        <h6 class="fw-bold mb-1">{{ doctor.name }}</h6>
                                                                        <p class="text-muted small mb-1">{{ doctor.position }}</p>
                                                                        <small class="text-success">
                                                                            <i class="fas fa-star me-1"></i>{{ doctor.rating }}/5
                                                                        </small>
                                                                    </div>
                                                                </div>
                                                                <div class="mt-2" v-if="selectedDoctor === doctor.id">
                                                                    <small class="text-primary">
                                                                        <i class="fas fa-check-circle me-1"></i>Đã chọn
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 2: Choose Date & Time -->
                                        <div v-show="currentStep === 2">
                                            <h4 class="fw-bold mb-4">
                                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                                Bước 2: Chọn ngày và giờ khám
                                            </h4>

                                            <div class="row">
                                                <div class="col-md-6 mb-4">
                                                    <label class="form-label fw-semibold">
                                                        Chọn ngày khám <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="date" class="form-control form-control-lg" v-model="selectedDate" :min="minDate">
                                                </div>

                                                <div class="col-md-6 mb-4" v-if="selectedDate">
                                                    <label class="form-label fw-semibold">
                                                        Chọn giờ khám <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                                        <button type="button" 
                                                            class="btn btn-sm" 
                                                            :class="getTimeSlotClass(slot)"
                                                            :disabled="!slot.available"
                                                            @click="selectTimeSlot(slot.time)"
                                                            v-for="slot in timeSlots" :key="slot.time">
                                                            {{ slot.time }}
                                                            <small class="d-block" v-if="!slot.available">(Đã đầy)</small>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 3: Patient Information -->
                                        <div v-show="currentStep === 3">
                                            <h4 class="fw-bold mb-4">
                                                <i class="fas fa-clipboard-list text-primary me-2"></i>
                                                Bước 3: Thông tin bệnh nhân
                                            </h4>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        Họ và tên <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" class="form-control" v-model="patientInfo.name"
                                                        placeholder="Nhập họ và tên đầy đủ">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        Số điện thoại <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="tel" class="form-control" v-model="patientInfo.phone"
                                                        placeholder="0987654321">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Email</label>
                                                    <input type="email" class="form-control" v-model="patientInfo.email"
                                                        placeholder="email@example.com">
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Ngày sinh</label>
                                                    <input type="date" class="form-control" v-model="patientInfo.birthDate">
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label class="form-label fw-semibold">Địa chỉ</label>
                                                    <input type="text" class="form-control" v-model="patientInfo.address"
                                                        placeholder="Nhập địa chỉ đầy đủ">
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        Lý do khám <span class="text-danger">*</span>
                                                    </label>
                                                    <textarea class="form-control" rows="4" v-model="patientInfo.reason"
                                                        placeholder="Mô tả chi tiết triệu chứng và lý do khám bệnh"></textarea>
                                                </div>

                                                <div class="col-12 mb-3">
                                                    <label class="form-label fw-semibold">Số thẻ bảo hiểm y tế</label>
                                                    <input type="text" class="form-control" v-model="patientInfo.insuranceNumber"
                                                        placeholder="Nhập số thẻ BHYT (nếu có)">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 4: Confirmation -->
                                        <div v-show="currentStep === 4">
                                            <h4 class="fw-bold mb-4">
                                                <i class="fas fa-check-circle text-primary me-2"></i>
                                                Bước 4: Xác nhận thông tin
                                            </h4>
                                            <div class="card bg-light mb-4">
                                                <div class="card-header bg-primary text-white">
                                                    <h5 class="mb-0 text-white">
                                                        <i class="fas fa-calendar-check me-2"></i>
                                                        Thông tin lịch khám
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Chuyên khoa:</strong>
                                                            <div class="text-primary">{{ getSpecialtyName() }}</div>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Bác sĩ:</strong>
                                                            <div class="text-primary">{{ getDoctorName() }}</div>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Ngày khám:</strong>
                                                            <div class="text-primary">{{ formatDate(selectedDate) }}</div>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Giờ khám:</strong>
                                                            <div class="text-primary">{{ selectedTime }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Patient Info -->
                                            <div class="card bg-light">
                                                <div class="card-header bg-info text-white">
                                                    <h5 class="mb-0 text-white">
                                                        <i class="fas fa-user me-2"></i>
                                                        Thông tin bệnh nhân
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Họ và tên:</strong>
                                                            <div>{{ patientInfo.name || 'Chưa nhập' }}</div>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Số điện thoại:</strong>
                                                            <div>{{ patientInfo.phone || 'Chưa nhập' }}</div>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Email:</strong>
                                                            <div>{{ patientInfo.email || 'Không có' }}</div>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <strong>Ngày sinh:</strong>
                                                            <div>{{ formatDate(patientInfo.birthDate) || 'Không có' }}</div>
                                                        </div>
                                                        <div class="col-12 mb-2">
                                                            <strong>Địa chỉ:</strong>
                                                            <div>{{ patientInfo.address || 'Không có' }}</div>
                                                        </div>
                                                        <div class="col-12 mb-2">
                                                            <strong>Lý do khám:</strong>
                                                            <div class="text-break">{{ patientInfo.reason || 'Chưa nhập' }}</div>
                                                        </div>
                                                        <div class="col-12">
                                                            <strong>Số BHYT:</strong>
                                                            <div>{{ patientInfo.insuranceNumber || 'Không có' }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Navigation Buttons -->
                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-outline-secondary" @click="prevStep" v-if="currentStep > 1">
                                                <i class="fas fa-arrow-left me-2"></i>Quay lại
                                            </button>

                                            <button type="button" class="btn btn-primary ms-auto" @click="nextStep" v-if="currentStep < 4" :disabled="!canProceed">
                                                Tiếp tục<i class="fas fa-arrow-right ms-2"></i>
                                            </button>

                                            <button type="button" class="btn btn-success ms-auto" @click="submitBooking" v-if="currentStep === 4">
                                                <i class="fas fa-check me-2"></i>Xác nhận đặt lịch
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <!-- Hướng dẫn đặt lịch -->
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-body p-4">
                                        <h5 class="fw-bold mb-4 border-bottom pb-2 d-flex align-items-center gap-2">
                                            <span
                                                class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10"
                                                style="width: 38px; height: 38px;">
                                                <i class="fa-solid fa-thumbtack text-white fs-4"></i>
                                            </span>
                                            <span class="ms-1">Hướng dẫn đặt lịch</span>
                                        </h5>
                                        <ul class="list-group list-group-flush">
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-start">
                                                <div class="me-3 mt-1">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-user-doctor text-white fs-4"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Bước 1: Chọn chuyên khoa và bác sĩ</div>
                                                    <div class="text-muted small">Chọn chuyên khoa phù hợp với nhu cầu
                                                        khám và bác sĩ
                                                        mong muốn</div>
                                                </div>
                                            </li>
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-start">
                                                <div class="me-3 mt-1">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-calendar-days text-white fs-4"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Bước 2: Chọn thời gian</div>
                                                    <div class="text-muted small">Chọn ngày và giờ khám phù hợp với lịch
                                                        của bạn</div>
                                                </div>
                                            </li>
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-start">
                                                <div class="me-3 mt-1">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-clipboard-list text-white fs-4"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Bước 3: Điền thông tin</div>
                                                    <div class="text-muted small">Cung cấp thông tin cá nhân và lý do
                                                        khám</div>
                                                </div>
                                            </li>
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-start">
                                                <div class="me-3 mt-1">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-circle-check text-white fs-4"></i>
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Bước 4: Xác nhận</div>
                                                    <div class="text-muted small">Kiểm tra và xác nhận thông tin đặt
                                                        lịch</div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Lưu ý quan trọng -->
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <h5 class="fw-bold mb-4 border-bottom pb-2 d-flex align-items-center gap-2">
                                            <span
                                                class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10"
                                                style="width: 38px; height: 38px;">
                                                <i class="fa-solid fa-triangle-exclamation text-warning fs-4"></i>
                                            </span>
                                            <span class="ms-1">Lưu ý quan trọng</span>
                                        </h5>
                                        <ul class="list-group list-group-flush">
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-center">
                                                <div class="me-3">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-calendar-alt text-warning fs-4"></i>
                                                    </span>
                                                </div>
                                                <div class="text-muted small">Đến trước giờ hẹn 15-30 phút để làm thủ
                                                    tục</div>
                                            </li>
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-center">
                                                <div class="me-3">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-id-badge text-warning fs-4"></i>
                                                    </span>
                                                </div>
                                                <div class="text-muted small">Mang theo CMND/CCCD và thẻ BHYT (nếu có)
                                                </div>
                                            </li>
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-center">
                                                <div class="me-3">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-notes-medical text-warning fs-4"></i>
                                                    </span>
                                                </div>
                                                <div class="text-muted small">Mang theo các kết quả xét nghiệm, chẩn
                                                    đoán trước đây (nếu
                                                    có)</div>
                                            </li>
                                            <li
                                                class="list-group-item border-0 px-0 py-3 bg-transparent d-flex align-items-center">
                                                <div class="me-3">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fa-solid fa-edit text-warning fs-4"></i>
                                                    </span>
                                                </div>
                                                <div class="text-muted small">Có thể thay đổi lịch hẹn trước 24 giờ
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            currentStep: 1,
            selectedSpecialty: '',
            selectedDoctor: '',
            selectedDate: '',
            selectedTime: '',
            patientInfo: {
                name: '',
                phone: '',
                email: '',
                birthDate: '',
                address: '',
                reason: '',
                insuranceNumber: ''
            },
            steps: [
                { icon: 'fa-solid fa-stethoscope' },
                { icon: 'fas fa-calendar-alt' },
                { icon: 'fas fa-clipboard-list' },
                { icon: 'fas fa-check' }
            ],
            doctors: [
                { id: 1, name: 'BS. Nguyễn Văn A', position: 'Trưởng khoa Tim mạch', rating: 4.8 },
                { id: 2, name: 'BS. Trần Thị B', position: 'Bác sĩ chuyên khoa I', rating: 4.7 },
                { id: 3, name: 'BS. Lê Minh C', position: 'Phó trưởng khoa', rating: 4.9 },
                { id: 4, name: 'BS. Phạm Văn D', position: 'Bác sĩ chuyên khoa II', rating: 4.6 }
            ],
            timeSlots: [
                { time: '08:00', available: true },
                { time: '08:30', available: true },
                { time: '09:00', available: false },
                { time: '09:30', available: true },
                { time: '10:00', available: true },
                { time: '10:30', available: false },
                { time: '14:00', available: true },
                { time: '14:30', available: true },
                { time: '15:00', available: true },
                { time: '15:30', available: false },
                { time: '16:00', available: true },
                { time: '16:30', available: true }
            ]
        }
    },
    computed: {
        progressWidth() {
            return ((this.currentStep - 1) / 3) * 100;
        },
        minDate() {
            const today = new Date();
            return today.toISOString().split('T')[0];
        },
        canProceed() {
            switch (this.currentStep) {
                case 1:
                    return this.selectedSpecialty && this.selectedDoctor;
                case 2:
                    return this.selectedDate && this.selectedTime;
                case 3:
                    return this.patientInfo.name && this.patientInfo.phone && this.patientInfo.reason;
                default:
                    return true;
            }
        }
    },
    methods: {
        getStepClass(step) {
            return {
                'bg-primary text-white': step <= this.currentStep,
                'bg-light text-muted': step > this.currentStep
            };
        },
        getTimeSlotClass(slot) {
            if (!slot.available) {
                return 'btn-secondary';
            }
            return this.selectedTime === slot.time ? 'btn-primary' : 'btn-outline-primary';
        },
        selectDoctor(doctorId) {
            this.selectedDoctor = doctorId;
        },
        selectTimeSlot(time) {
            this.selectedTime = time;
        },
        formatDate(dateString) {
            if (!dateString) return '';
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            return new Date(dateString).toLocaleDateString('vi-VN', options);
        },
        getSpecialtyName() {
            const specialties = {
                '1': 'Tim mạch',
                '2': 'Nội tổng quát',
                '3': 'Nhi khoa'
            };
            return specialties[this.selectedSpecialty] || '';
        },
        getDoctorName() {
            const doctor = this.doctors.find(d => d.id === this.selectedDoctor);
            return doctor ? doctor.name : '';
        },
        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
            }
        },
        nextStep() {
            if (this.currentStep < 4 && this.canProceed) {
                this.currentStep++;
            }
        },
        submitBooking() {
            alert('Đặt lịch thành công! (Demo)');
            // Reset form
            this.currentStep = 1;
            this.selectedSpecialty = '';
            this.selectedDoctor = '';
            this.selectedDate = '';
            this.selectedTime = '';
            this.patientInfo = {
                name: '',
                phone: '',
                email: '',
                birthDate: '',
                address: '',
                reason: '',
                insuranceNumber: ''
            };
        }
    }
}
</script>
