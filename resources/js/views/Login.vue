<template lang="">
    <div class="login-wrapper">
        <div class="card">
            <div class="card-header">
                <h3>Login Form</h3>
            </div>
            <div class="card-body" :style="{ backgroundImage: `url(${bgImage})`, backgroundSize: 'cover', backgroundPosition: 'center'}">
                <div class="alert alert-danger" v-if="error != '' " role="alert">
                  {{ error }}
                </div>
               <div class="form-group">
                 <label for="email">Email</label>
                 <input type="text" name="email" id="email" v-model="form.user_email" class="form-control" placeholder="" >
               </div>

               <div class="form-group">
                 <label for="password">Password</label>
                 <div class="input-group" style="width:70%">
                    <input :type="showpassword ? 'text' : 'password' " name="password" id="password" v-model="form.user_password" class="form-control" placeholder="">
                    <button class="btn btn-outline-secondary" v-on:click="showpassworddata()">
                        <span v-if="showpassword">🙈</span>
                        <span v-else>👁️</span>
                    </button>
                 </div>
               </div>

               <button type="button" class="btn btn-primary" v-on:click="loginbtn()">Login</button>
            </div>
            <div class="card-footer">
                <p>Create An Acoount??</p>
                <!-- <button class="btn btn-primary" v-on:click="signuppage()">SignUp</button> -->
                <!-- <router-link to="/SignUp">SignUp</router-link> -->
            </div>
        </div>
    </div>
</template>
<script>
import axios from 'axios';
import cardbackground from '@/assets/logo.png'
export default {
    name:"LoginComp",
    data(){
        return{
            showpassword:false,
            form:{
                user_email:'',
                user_password:''
            },
            error:'',
            bgImage: cardbackground
        }
    },
    methods:{
        showpassworddata(){
             this.showpassword=!this.showpassword
        },
        signuppage(){
            this.$router.push({name:"SignUp"});
        },
        async loginbtn(){
            try{
                let result = await axios.post("login",this.form);
                console.log(result.data.data)
                if(result.data.data.success === true)
                {
                    let fulldata = result.data.data
                    // console.log("helklo")
                    sessionStorage.setItem('fulldata', JSON.stringify(fulldata));
                    this.$router.push({
                        name:'Dashboard',
                    })
                }
            } catch(error)
            {
                console.log(error.response.data)
                this.error = JSON.parse(JSON.stringify(error.response.data.errors))
            }
        }
    },


}
</script>
<style scoped>
    .login-wrapper {
    height: 100vh; /* full screen */
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f0f2f5; /* optional background */
    }
    .card{
        width: 400px;
        margin: 0 auto;
        vertical-align: middle;

    }
    .form-group{
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    input{
        width: 70%;
    }
    label{
        margin: 0;
    }
    /* .card-body
    {
        background-image: url('../assets/logo.png');
        background-size: cover;
        background-position: center;
    } */
    .card-footer
    {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 15px;
        background-color: #f8f9fa;
        border-top: 1px solid #ddd;
    }
    .card-footer p {
        margin: 0;
        font-size: 14px;
        color: #333;
    }

    .card-footer .btn {
        padding: 6px 12px;
        font-size: 14px;
    }
</style>
