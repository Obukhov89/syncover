<template>
    <h2 class="user-name">{{ user_data.last_name }} {{ user_data.first_name }} {{ user_data.second_name }}</h2>
    <nav class="profile-tabs">
        <button v-for = "(item, index) in buttons_arr"
                :class = "['tab-btn', {active: index === this.active_tab}]"
                :key = "index"
                @click="handleClick(index, item)">
            {{item.name}}
        </button>
    </nav>
</template>

<script>
export default {
    name: "UserCard",
    data(){
        return{
            user_id: '',
            user_data:{},
            buttons_arr: [
                {name: 'Основное'},
                {name: 'Активность'},
                {name: 'Тесты и результаты'},
                {name: 'Безопасность', action: 'get_permissions'}
            ],
            active_tab: 0
        }
    },
    methods:{
        getUserId(id){
            let dataUser = {
                user_id: id
            }
            axios.post('/getUserById', dataUser).then(response => {
                this.user_data = response.data;
            })
        },

        handleClick(index, item){
            this.active_tab = index;

            if (item.action && typeof this[item.action] === 'function') {
                this[item.action](this.user_id);
            }
        },
    },

    mounted() {
        this.user_id = this.$route.params.id;
        this.getUserId(this.user_id)
    }
}
</script>

<style scoped>
    .profile-tabs{
        width: 700px;
        display: flex;
        align-items: center;

    }
</style>
