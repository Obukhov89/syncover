<template>
    <h1>Панель ролей</h1>
    <form class="form">
        <table class="table">
            <thead>
            <tr>
                <th style="padding: 10px; background: #f0f0f0;">Действия / Роли</th>
                <th style="text-align: center" v-for="(item, index) in this.resolutions">
                    {{ item.name }}
                </th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(role, index) in roles_tab">
                <td>{{ role.name }}</td>
                <td style="text-align: center" v-for="resolution in resolutions">
                    <label class="custom-checkbox">
                        <input type="checkbox" name="resolutions[]" :id="resolution.id">
                        <span class="checkmark"></span>
                    </label>
                </td>
            </tr>
            </tbody>
        </table>
        <button class="btn save">Сохранить</button>
    </form>

</template>


<script>
export default {
    name: "RolesPanel",
    data() {
        return {
            'roles_tab': [],
            'resolutions': []
        }
    },
    methods: {
        getRolesAndActions() {
            axios.get('/getAllPermissionsAndRoles').then((response) => {
                this.roles_tab = response.data.roles;
                this.resolutions = response.data.resolutions
                console.log(response.data)
            })
        }
    },
    mounted() {
        this.getRolesAndActions()
    }
}
</script>

<style scoped>


.form {
    width: 100%;
}


</style>
