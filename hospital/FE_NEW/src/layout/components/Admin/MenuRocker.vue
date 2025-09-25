<template>
    <div class="nav-container primary-menu">
        <div class="mobile-topbar-header">
            <div>
                <img src="https://img5.thuthuatphanmem.vn/uploads/2021/07/12/logo-benh-vien-my_090236370.png" class="logo-icon" alt="logo icon">
            </div>
            <div>
                <h4 class="logo-text">Hospital Admin</h4>
            </div>
            <div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i></div>
        </div>

        <nav class="navbar navbar-expand-xl w-100">
            <ul class="navbar-nav justify-content-start flex-grow-1 gap-1">

                <!-- Dashboard -->
                <li class="nav-item">
                    <router-link to="/admin/dashboard" class="nav-link">
                        <div class="parent-icon"><i class="bx bx-home-circle text-primary"></i></div>
                        <div class="menu-title">Dashboard</div>
                    </router-link>
                </li>

                <!-- Quản lý Bác sĩ -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="parent-icon"><i class="bx bx-user-pin text-success"></i></div>
                        <div class="menu-title">Quản lý Bác sĩ</div>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="nav-item">
                            <router-link to="/admin/bac-si" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-list-ul text-secondary"></i></div>
                                <div class="menu-title">Danh sách Bác sĩ</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/bac-si/lich-lam-viec" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-calendar-check text-warning"></i></div>
                                <div class="menu-title">Lịch làm việc</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/lich-hen" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-calendar text-danger"></i></div>
                                <div class="menu-title">Lịch hẹn</div>
                            </router-link>
                        </li>
                    </ul>
                </li>

                <!-- Quản lý Bệnh nhân -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="parent-icon"><i class="bx bx-user text-info"></i></div>
                        <div class="menu-title">Quản lý Bệnh nhân</div>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="nav-item">
                            <router-link to="/admin/benh-nhan" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-list-ul text-secondary"></i></div>
                                <div class="menu-title">Danh sách Bệnh nhân</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/ho-so-benh-an" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-folder text-warning"></i></div>
                                <div class="menu-title">Hồ sơ bệnh án</div>
                            </router-link>
                        </li>
                    </ul>
                </li>

                <!-- Quản lý Chuyên khoa -->
                <li class="nav-item">
                    <router-link to="/admin/chuyen-khoa" class="nav-link">
                        <div class="parent-icon"><i class="bx bx-user-pin text-success"></i></div>
                        <div class="menu-title">Quản lý Chuyên khoa</div>
                    </router-link>
                </li>

                <!-- Quản lý Phòng khám -->
                <li class="nav-item">
                    <router-link to="/admin/phong-kham" class="nav-link">
                        <div class="parent-icon"><i class="bx bx-plus-medical text-info"></i></div>
                        <div class="menu-title">Quản lý Phòng khám</div>
                    </router-link>
                </li>

                <!-- Phân quyền -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="parent-icon"><i class="bx bx-id-card text-dark"></i></div>
                        <div class="menu-title">Phân quyền</div>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="nav-item">
                            <router-link to="/admin/nhan-vien" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-user text-primary"></i></div>
                                <div class="menu-title">Nhân viên</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/phan-quyen" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-lock text-danger"></i></div>
                                <div class="menu-title">Phân quyền</div>
                            </router-link>
                        </li>
                    </ul>
                </li>

                <!-- Thống kê & Báo cáo -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="parent-icon"><i class="bx bx-bar-chart text-success"></i></div>
                        <div class="menu-title">Thống kê & Báo cáo</div>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="nav-item">
                            <router-link to="/admin/thong-ke/lich-hen-chuyen-khoa" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-calendar text-primary"></i></div>
                                <div class="menu-title">Lịch hẹn theo chuyên khoa</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/thong-ke/lich-hen-bac-si" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-calendar text-success"></i></div>
                                <div class="menu-title">Lịch hẹn theo bác sĩ</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/thong-ke/bac-si-theo-phong-kham" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-calendar text-info"></i></div>
                                <div class="menu-title">Bác sĩ theo phòng khám</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/thong-ke/lich-lam-viec-theo-phong-kham" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-calendar text-warning"></i></div>
                                <div class="menu-title">Lịch làm việc theo phòng khám</div>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/admin/thong-ke/benh-nhan-theo-bac-si" class="nav-link">
                                <div class="parent-icon"><i class="bx bx-calendar text-danger"></i></div>
                                <div class="menu-title">Bệnh nhân theo bác sĩ</div>
                            </router-link>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</template>

<script>
export default {
    name: 'MenuRocker'
}
</script>

<style scoped>
</style>
