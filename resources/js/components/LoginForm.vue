<template>
    <div class="login-page">
        <form @submit.prevent="onsubmit" class="form_registration" method="post">
            <div class="headerLogin"> Вход в систему</div>
            <input type="text" name="login" v-model="user.login" placeholder="Логин">
            <input type="password" name="password" v-model="user.password" placeholder="Пароль">
            <button class="btnLogin" @click="login()">
                Войти
            </button>
        </form>
    </div>
</template>

<script>
import axios from "axios";
import {useAuthStore} from "../store/auth.store.js";
// import router from "../router";

export default {
    name: "LoginForm",
    data() {
        return {
            user: {
                login: '',
                password: ''
            }
        }
    },
    methods: {
        login() {
            const auth = useAuthStore();
            axios.post('/login', this.user)
                .then((response) => {
                    console.log(response.data);
                    auth.login(response.data);
                    // router.push({name: 'Home'})
                })
                .catch((error) => {
                    if (error.response) {
                        console.log(error.response.data.error)
                    }
                })
        }
    }
}
</script>

<style scoped>
.login-page {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 120px);
}

.form_registration {
    width: 100%;
    max-width: 400px;
    background-color: #ffffff;
    border-radius: 10px;
    padding: 40px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
}

.headerLogin {
    text-align: center;
    font-family: 'Roboto', sans-serif;
    font-size: 22px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #333333;
}

.form_registration input {
    width: 100%;
    height: 50px;
    padding-left: 15px;
    border-radius: 5px;
    border: 1px solid #ccc;
    background-color: #ffffff;
    color: #333333;
    font-size: 16px;
}

.btnLogin {
    width: 105%;
    height: 50px;
    border: none;
    border-radius: 5px;
    background-color: #3f3aae;
    font-family: Roboto, sans-serif;
    font-size: 16px;
    font-weight: 500;
    text-transform: uppercase;
    color: #ffffff;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btnLogin:hover {
    background-color: #34495e;
    color: white;
}

@media (max-width: 480px) {
    .form_registration {
        padding: 30px;
    }
}

</style>
