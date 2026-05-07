import {defineStore} from "pinia";

export const useAuthStore = defineStore('auth', {
    state: () => ({
        last_name: '',
        first_name: '',
        second_name: '',
        email: '',
        roles: [],
        name_role: '',
        id_user: 0,
        isAuth: false,
    }),
    actions: {

        login(payload) {

            if (payload.user.id !== 0) {
                this.isAuth = true;
                this.last_name = payload.user.last_name
                this.first_name = payload.user.first_name
                this.second_name = payload.user.second_name
                this.email = payload.user.email

                payload.user.roles.forEach((item, index) => {
                    this.roles.push(item.id)
                })

                this.id_user = payload.user.id
            }

        },

        logout() {
            this.isAuth = false;
            this.last_name = '';
            this.first_name = ''
            this.second_name = ''
            this.email = '';
            this.roles = [];
            this.id_user = 0
        }
    },
    persist: true
})
