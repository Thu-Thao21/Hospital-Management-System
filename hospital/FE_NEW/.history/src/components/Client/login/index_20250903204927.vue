<template>
    <div class="login-wrapper">
        <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
            <div class="container-fluid">
                <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
                    <div class="col mx-auto">
                        <div class="mb-4 text-center">
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="border p-4 rounded">
                                    <div class="text-center">
                                        <h3 class="">Đăng nhập</h3>
                                    </div>
                                    <div class="form-body">
                                        <div class="row g-3" >
                                            <div class="col-12">
                                                <label class="form-label">Email</label>
                                                <input v-model="login.email" type="email" class="form-control"  required />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Mật khẩu</label>
                                                <div class="input-group">
                                                    <input v-model="login.password" :type="showPassword ? 'text' : 'password'" 
                                                          class="form-control border-end-0" 
                                                          required />
                                                    <span class="input-group-text bg-transparent" 
                                                          @click="showPassword = !showPassword">
                                                        <i class="bx" :class="showPassword ? 'bx-hide' : 'bx-show'"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    <button @click="DangNhap()"  class="btn btn-primary">Đăng nhập</button>
                                                </div>
                                            </div>
                                        </<i class="fas fa-divide    "></i>>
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
import axios from 'axios';



export default {
    name: 'AdminLogin',
    data() {
        return {
            login: {
                email: '',
                password: ''
            },
            showPassword: false,
            isLoading: false,
            error: null
        }
    },
    methods: {
       DangNhap(){
            axios
                .post("http://127.0.0.1:8000/api/benh-nhan/login", this.login)
                .then(res => {
                    if(res.data.status) {
                        this.$toast.success(res.data.message);
                        //this.$router.push("/profile");//Chuyển sang page profile
                        localStorage.setItem("token_benh_nhan", res.data.token);
                    }
                    else{
                        this.$toast.console.error(res.data.message);
                        this.login.password = '';
                    }
                });
        }
    }
}
</script>
