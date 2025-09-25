<template>
    <div>
        
    </div>
</template>
<script>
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
            
       }
    },
}
</script>
<style>
    
</style>