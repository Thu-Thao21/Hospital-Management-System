<template>
  <div class="container active d-flex align-items-center justify-content-center min-vh-100">
    <div class="login-container p-4 shadow rounded bg-white" style="max-width: 420px; width: 100%;">
      
      <!-- SVG Yeti -->
      <div class="text-center mb-4">
        <svg
          class="yeti"
          viewBox="0 0 200 200"
          xmlns="http://www.w3.org/2000/svg"
          aria-hidden="true"
          width="180"
          height="180"
        >
          <!-- đầu -->
          <circle cx="100" cy="100" r="70" fill="#87CEFA" stroke="#2b2b2b" stroke-width="3" />
          <!-- tai -->
          <circle cx="40" cy="70" r="18" fill="#87CEFA" stroke="#2b2b2b" stroke-width="2" />
          <circle cx="160" cy="70" r="18" fill="#87CEFA" stroke="#2b2b2b" stroke-width="2" />
          <!-- sừng -->
          <path d="M30 50 C20 20, 60 20, 50 55" fill="none" stroke="#333" stroke-width="4" stroke-linecap="round" />
          <path d="M170 50 C180 20, 140 20, 150 55" fill="none" stroke="#333" stroke-width="4" stroke-linecap="round" />
          <!-- mắt -->
          <circle cx="75" cy="95" r="15" fill="#fff" stroke="#2b2b2b" stroke-width="2" />
          <circle cx="125" cy="95" r="15" fill="#fff" stroke="#2b2b2b" stroke-width="2" />
          <circle cx="75" cy="95" r="6" fill="#000" />
          <circle cx="125" cy="95" r="6" fill="#000" />
          <!-- miệng -->
          <path d="M75 130 Q100 150 125 130" stroke="#2b2b2b" stroke-width="3" fill="none" />
          <!-- răng nanh -->
          <path d="M85 130 L90 145 L95 130Z" fill="#fff" stroke="#2b2b2b" stroke-width="1" />
          <path d="M115 130 L110 145 L105 130Z" fill="#fff" stroke="#2b2b2b" stroke-width="1" />
        </svg>
      </div>

      <!-- Tiêu đề -->
      <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">Welcome, Admin!</h3>
      </div>

      <!-- Form -->
      <form @submit.prevent="DangNhap">
        <!-- Email -->
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input
            v-model="user.email"
            type="email"
            class="form-control"
            placeholder="example@email.com"
            required
          />
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label class="form-label">Mật khẩu</label>
          <div class="input-group">
            <input
              v-model="user.password"
              :type="showPassword ? 'text' : 'password'"
              class="form-control border-end-0"
              placeholder="Nhập mật khẩu..."
              required
            />
            <span class="input-group-text bg-transparent" @click="showPassword = !showPassword" style="cursor: pointer;">
              <i class="bx" :class="showPassword ? 'bx-hide' : 'bx-show'"></i>
            </span>
          </div>
        </div>

        <!-- Nút Đăng nhập -->
        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-primary">Đăng nhập</button>
        </div>
      </form>
    </div>
  </div>
</template>


<script>
import baseRequestAdmin from '../../../core/baseRequestAdmin';
import { createToaster } from "@meforma/vue-toaster";
const toaster = createToaster({ position: "top-right" });
export default {
    data() {
        return {
            user: {
                email: '',
                password: ''
            },
            showPassword: false,
        }
    },
    methods: {
        DangNhap() {
            baseRequestAdmin.post('admin/login', this.user)
                .then((res) => {
                    if (res.data.status) {
                        toaster.success(res.data.message)
                        this.user = {};
                        localStorage.setItem('token_admin',res.data.token);
                        this.$router.push('/admin/profile');
                    } else {
                        toaster.error(res.data.message);
                    }
                })
                .catch((err) => {
                    const listErr = err.response.data.errors;
                    Object.values(listErr).forEach((error) => {
                            toaster.error(error[0]);
                    });
                });
        }
    }
}
</script>
