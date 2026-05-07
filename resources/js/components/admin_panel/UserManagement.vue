<template>
    <table class="table">
        <thead>
            <tr>
                <th>№ п.п.</th>
                <th>Логин</th>
                <th>Фамилия</th>
                <th>Имя</th>
                <th>Отчетсво</th>
                <th>Активность</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(userItem, item) in this.usersList" key="{{item}}">
                <td>{{userItem.id}}</td>
                <td><router-link :to="`/admin/user/${userItem.id}`">{{userItem.login}}</router-link></td>
                <td>{{userItem.last_name}}</td>
                <td>{{userItem.first_name}}</td>
                <td>{{userItem.second_name}}</td>
                <td>--</td>
            </tr>
        </tbody>
    </table>
</template>

<script>
export default {
    name: "UserManagement",
    data(){
        return{
            usersList: []
        }
    },
    methods:{
        getAllUsers() {
            axios.get('/getAllUsers').then(response => {
                this.usersList = response.data
                console.log(response);
            })
        }
    },

    mounted() {
        this.getAllUsers()
    }
}
</script>

<style scoped>

</style>
