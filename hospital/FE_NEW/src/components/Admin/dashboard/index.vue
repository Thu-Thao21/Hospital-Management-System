<template>
  <div class="row g-4">
    <!-- Cột trái: Cards -->
    <div class="col-lg-4">
      <!-- Tổng lịch hẹn -->
      <div class="card radius-10 border-start border-0 border-4 border-info shadow-sm mb-4">
        <div class="card-body p-4">
          <div class="d-flex align-items-center">
            <div class="text-wrap">
              <p class="mb-1 text-secondary fw-bold fs-5">
                <i class="bx bx-calendar text-info me-2"></i> Tổng lịch hẹn
              </p>
              <h2 class="my-2 text-info fw-bold">{{ stats.tong_lich_hen || 0 }}</h2>
              <p class="mb-0 text-success fs-6">
                <i class="bx bxs-calendar"></i> Tất cả các lịch hẹn
              </p>
            </div>
            <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto d-flex align-items-center justify-content-center" style="width:70px; height:70px;">
              <i class="bx bxs-calendar-check fs-2"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Lịch hẹn tháng này -->
      <div class="card radius-10 border-start border-0 border-4 border-danger shadow-sm mb-4">
        <div class="card-body p-4">
          <div class="d-flex align-items-center">
            <div class="text-wrap">
              <p class="mb-1 text-secondary fw-bold fs-5">
                <i class="bx bx-calendar-star text-danger me-2"></i> Lịch hẹn tháng này
              </p>
              <h2 class="my-2 text-danger fw-bold">{{ stats.lich_hen_thang_nay || 0 }}</h2>
              <p class="mb-0 text-danger fs-6">
                <i class="bx bxs-calendar-star"></i> Trong tháng
              </p>
            </div>
            <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto d-flex align-items-center justify-content-center" style="width:70px; height:70px;">
              <i class="bx bx-calendar fs-2"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Lịch hẹn thành công -->
      <div class="card radius-10 border-start border-0 border-4 border-success shadow-sm mb-4">
        <div class="card-body p-4">
          <div class="d-flex align-items-center">
            <div class="text-wrap">
              <p class="mb-1 text-secondary fw-bold fs-5">
                <i class="bx bx-check-circle text-success me-2"></i> Lịch hẹn thành công
              </p>
              <h2 class="my-2 text-success fw-bold">{{ stats.lich_hen_thanh_cong || 0 }}</h2>
              <p class="mb-0 text-success fs-6">
                <i class="bx bxs-check-circle"></i> {{ stats.ty_le_thanh_cong || 0 }}% tỷ lệ thành công
              </p>
            </div>
            <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto d-flex align-items-center justify-content-center" style="width:70px; height:70px;">
              <i class="bx bxs-check-square fs-2"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Đánh giá trung bình -->
      <div class="card radius-10 border-start border-0 border-4 border-warning shadow-sm">
        <div class="card-body p-4">
          <div class="d-flex align-items-center">
            <div class="text-wrap">
              <p class="mb-1 text-secondary fw-bold fs-5">
                <i class="bx bxs-star text-warning me-2"></i> Đánh giá trung bình
              </p>
              <h2 class="my-2 text-warning fw-bold">{{ stats.danh_gia_trung_binh || 0 }}/5</h2>
              <p class="mb-0 text-warning fs-6">
                <i class="bx bxs-star"></i> Mức độ hài lòng
              </p>
            </div>
            <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto d-flex align-items-center justify-content-center" style="width:70px; height:70px;">
              <i class="bx bxs-star fs-2"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Cột phải: Biểu đồ -->
    <div class="col-lg-8">
      <div class="card shadow-sm radius-10 h-100">
        <div class="card-body p-4">
          <div class="text-center mb-3 pb-2 border-bottom">
            <h3 class="fw-bold text-primary mb-0">
              <i class="bx bx-bar-chart-alt-2 me-2"></i> Thống kê lịch hẹn tháng {{ currentMonth }}/{{ currentYear }}
            </h3>
            <small class="text-muted">Biểu đồ số lượng lịch hẹn theo ngày</small>
          </div>
          <div style="height: 450px">
            <Line v-if="chartData.labels.length > 0" :data="chartData" :options="chartOptions" />
            <p v-else class="text-center text-muted mt-5">Chưa có dữ liệu để hiển thị</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>




<script>
import { Bar, Line } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement
} from 'chart.js'

ChartJS.register(
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement
)

import baseRequestAdmin from '../../../core/baseRequestAdmin'

export default {
  name: 'AdminDashboard',
  components: { Bar, Line },
  data() {
    return {
      stats: {},
      begin: '',
      end: '',
      currentMonth: '',
      currentYear: '',
      chartData: {
        labels: [],
        datasets: [{
          label: 'Số lịch hẹn',
          backgroundColor: '#27AE60',
          borderColor: '#27AE60',
          data: []
        }]
      },
      chartOptions: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1
            }
          }
        }
      }
    }
  },

  mounted() {
    this.initializeDates()
    this.loadDashboardData()
    this.loadAppointmentData()
  },

  methods: {
    initializeDates() {
      const date = new Date()
      const firstDay = new Date(date.getFullYear(), date.getMonth(), 2)
      this.currentMonth = (date.getMonth() + 1).toString().padStart(2, '0')
      this.currentYear = date.getFullYear()
      this.begin = firstDay.toISOString().slice(0, 10)
      this.end = date.toISOString().slice(0, 10)
    },

    formatNumber(num) {
      if (!num) return 0
      if (num >= 1000 && num < 1000000) {
        return (num / 1000).toFixed(1) + 'K'
      } else if (num >= 1000000 && num < 1000000000) {
        return (num / 1000000).toFixed(1) + 'M'
      } else if (num >= 1000000000) {
        return (num / 1000000000).toFixed(1) + 'B'
      }
      return num
    },

    formatCurrency(value) {
      return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
      }).format(value)
    },

    formatDateTime(datetime) {
      if (!datetime) return ''
      return new Date(datetime).toLocaleString('vi-VN')
    },

    async loadDashboardData() {
      baseRequestAdmin.get('admin/thong-ke/tong-quan')
        .then(res => {
            this.stats = res.data.data
        })
        .catch(error => {
          console.error('Error loading dashboard data:', error)
        })
    },

    async loadAppointmentData() {
      baseRequestAdmin.get(`admin/thong-ke/lich-hen/${this.begin}/${this.end}`)
        .then(res => {
          if (res.data.status) {
            this.chartData = {
              ...this.chartData,
              labels: res.data.labels || [],
              datasets: [{
                ...this.chartData.datasets[0],
                data: res.data.data || []
              }]
            }
          }
        })
        .catch(error => {
          console.error('Error loading appointment data:', error)
        })
    }
  }
}
</script>

<style scoped>
.widgets-icons-2 {
  width: 50px;
  height: 50px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
}

.widgets-icons-2 i {
  font-size: 27px;
}

.bg-gradient-scooter {
  background: #17ead9;
  background: -webkit-linear-gradient(45deg, #17ead9, #6078ea);
  background: linear-gradient(45deg, #17ead9, #6078ea);
}

.bg-gradient-bloody {
  background: #f54ea2;
  background: -webkit-linear-gradient(45deg, #f54ea2, #ff7676);
  background: linear-gradient(45deg, #f54ea2, #ff7676);
}

.bg-gradient-ohhappiness {
  background: #00b09b;
  background: -webkit-linear-gradient(45deg, #00b09b, #96c93d);
  background: linear-gradient(45deg, #00b09b, #96c93d);
}

.bg-gradient-blooker {
  background: #ffdf40;
  background: -webkit-linear-gradient(45deg, #ffdf40, #ff8359);
  background: linear-gradient(45deg, #ffdf40, #ff8359);
}

.radius-10 {
  border-radius: 10px;
}

.card {
  position: relative;
  display: flex;
  flex-direction: column;
  min-width: 0;
  word-wrap: break-word;
  background-color: #fff;
  background-clip: border-box;
  border: 0 solid rgba(0, 0, 0, 0.125);
  border-radius: 0.25rem;
}
</style>