<template>
    <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
        <div class="container">
            <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-2">
                <div class="col mx-auto">
                    <div class="my-4 text-center">
                        <img src="https://dzfullstack.com/assets/images/logo-img.png" width="180" alt="" />
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="border p-4 rounded">
                                <div class="text-center">
                                    <h3 class="">ĐĂNG NHẬP BÁC SĨ</h3>
                                </div>
                                <div class="login-separater text-center mb-4">
                                    <hr />
                                </div>
                                <div class="form-body">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Email</label>
                                            <div class="input-group">
                                                <div class="input-group-text bg-transparent">
                                                    <i class="fa-solid fa-envelope"></i>
                                                </div>
                                                <input v-model="login.email"  type="email"
                                                    class="form-control border-end-0">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Password</label>
                                            <div class="input-group">
                                                <div class="input-group-text bg-transparent"><i
                                                        class="fa-solid fa-lock"></i></div>
                                                <input v-model="login.password" type="password"
                                                    class="form-control border-end-0">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-grid">
                                                <button @click="DangNhap()" type="button" class="btn btn-primary" ><i
                                                        class="fa-solid fa-lock-open"></i>Đăng
                                                    Nhập</button>
                                            </div>
                                        </div>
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
import baseRequestBacsi from '../../../core/baseRequestBacsi';
export default {
    data() {
        return {
            login : {
                email : '',
                password: ''
            }
        }
    },
    methods: {
        DangNhap(){
            axios
                .post("http://127.0.0.1:8000/api/bac-si/login", this.login)
                .then(res => {
                    if(res.data.status) {
                        this.$toast.success(res.data.message);
                        this.$router.push("/bac-si/profile");//Chuyển sang page profile
                        localStorage.setItem("token_bac_si", res.data.token);
                    }
                    else{
                        this.$toast.console.error(res.data.message);
                        this.login.password = '';
                        this.$router.push("/bac-si/login");
                    }
                });
        }
    }
}
</script>
<style></style>