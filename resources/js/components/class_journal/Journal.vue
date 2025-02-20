<template>
    <div class="container">
        <table class="table_grade">
            <tr v-for="student in arrStudent" :key="student.id">
                <td>{{student.last_name}} {{student.first_name}} {{student.second_name}}</td>
                <td><input class="input_grade" type="text"></td>
                <td><input class="input_grade" type="text"></td>
                <td><input class="input_grade" type="text"></td>
                <td><input class="input_grade" type="text"></td>
                <td><input class="input_grade" type="text"></td>
                <td><input class="input_grade" type="text"></td>
                <td><input class="input_grade" type="text"></td>
            </tr>
        </table>
    </div>

</template>

<script>
import axios from "axios";

export default {
    name: "Journal",
    data(){
        return{
            arrStudent: []
        }
    },
    methods:{
        getRoutes(){
            let data = {
                id_group: this.$route.query.group_id
            }
            axios.post('/getListStudents', data).then((response) => {
                this.arrStudent = response.data
            })
        }
    },

    beforeMount() {
        this.getRoutes();
    }
}
</script>

<style scoped>
    .table_grade{
        width: 100%;
        margin-top: 2rem;
        text-align: center;
        border: 1px solid gray;
    }
    .table_grade td{
        width: 100px;
        border: 1px solid gray;
    }
    .input_grade{
        width: 80%;
        border: none;
    }
</style>
