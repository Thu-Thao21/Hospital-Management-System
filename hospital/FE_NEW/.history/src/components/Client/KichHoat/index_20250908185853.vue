<template>
    <div>
        
    </div>
</template>
<script>
import axios from 'axios';

export default {
    props: ['ma_code'],
    data() {
        return {
            ma_code : this.$route.params.ma_code,
        }
    },
    mounted() {
        console.log(this.ma_code);
    },
    methods: {
       kichHoat(){
            var payload = {
                ma_code: this.ma_code,
            };
            axios 
                .post('http://localhost:8000/api/benh-nhan/kich-hoat', payload)
                .then((res) => {
                    if((res) => {
                        this
                    })
                });
       }
    },
}
</script>
<style>
    
</style>