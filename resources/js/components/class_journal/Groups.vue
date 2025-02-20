<template>
    <div class="containerGroup">
        <p class="nameHeading">1-й курс</p>
        <button class="btnGroup" @click="getDisciplines(group.id)" v-for="group in arrGroups.firstCourse"
                :key="group.id">
            {{ group.nameGroup }}
        </button>
        <p class="nameHeading">2-й курс</p>
        <button class="btnGroup" @click="getDisciplines(group.id)" v-for="group in arrGroups.secondCourse"
                :key="group.id">
            {{ group.nameGroup }}
        </button>
    </div>
    <div class="containerGroup">
        <p class="nameHeading">3-й курс</p>
        <button class="btnGroup" @click="getDisciplines(group.id)" v-for="group in arrGroups.thirdCourse"
                :key="group.id">
            {{ group.nameGroup }}
        </button>
        <p class="nameHeading">4-й курс</p>
        <button class="btnGroup" @click="getDisciplines(group.id)" v-for="group in arrGroups.fourthCourse"
                :key="group.id">
            {{ group.nameGroup }}
        </button>
    </div>
    <div class="containerGroupDisciple">
        <div v-for="disciple in arrDis" :key="disciple.id">
            <button class="btnDis"  @click="checkJournal(disciple.id)">
                {{ disciple.nameDiscipline }}
            </button>
            <div class="container_btn">
                <button class="btnDisMinLeft">Классный журнал</button>
                <button class="btnDisMinRight">Учебный курс</button>
            </div>
        </div>

    </div>

</template>

<script>

import axios from "axios";
import {mapState} from "vuex/dist/vuex.mjs";
import router from "../../router";

export default {
    name: "GroupsList",
    data() {
        return {
            arrGroups: [],
            arrDis: [],
            id_group: 0
        }
    },
    computed:{
        ...mapState('auth', ['store']),

        getUserId(){
            return this.$store.state.auth.id_user
        }
    },
    methods: {
        getAllGroups() {
            axios.get('/getGroups').then((response) => {
                this.arrGroups = response.data
                return this.arrGroups
            })
        },

        async getDisciplines(id_group) {
            this.id_group = id_group
            let data = {
                id_group: id_group
            };

            axios.post('/getDiscipline', data).then((response) => {
                this.arrDis = response.data
                console.log(this.arrDis)
            });
        },

        checkJournal(disciple){
            let data = {
                id_group: this.id_group,
                id_disciple: disciple
            }

            axios.post('/check_journal', data).then((response) => {

                let payload = {
                    id_group: this.id_group,
                    id_disciple: disciple,
                    id_teacher: this.getUserId
                }
                if(response.data.length === 0){
                    axios.post('/createJournal', payload).then((response) => {
                        console.log(response.data)
                        router.push({name: 'journal',
                            query:{group_id: this.id_group, disciple_id: payload.id_disciple}})
                    })
                }else {
                    router.push({name: 'journal',
                        query:{group_id: this.id_group, disciple_id: payload.id_disciple}})
                }
            })
        }
    },

    beforeMount() {
        this.getAllGroups()
    }
}
</script>

<style scoped>
.containerGroup {
    margin-top: 10px;
    display: flex;
    align-items: center;
}

.containerGroupDisciple {
    width: 1400px;
    height: 800px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    justify-content: center;
}

.nameHeading {
    padding: 5px;
    font-family: 'Roboto', sans-serif;
    font-size: 20px;
    color: #7e7e7e;
}

.btnDisMinLeft{
    margin-left: 5px;
    width: 95px;
    height: 35px;
    border: none;
    border-radius: 2px;
    background-color: #1f6d17;
    color: #eeeeee;
    font-family: 'Roboto', sans-serif;
    font-size: 14px;

}
.btnDisMinRight{
    margin: 0 -4px 0 43px;
    width: 95px;
    height: 35px;
    border: none;
    border-radius: 2px;
    background-color: #1f6d17;
    color: #eeeeee;
    font-family: 'Roboto', sans-serif;
    font-size: 14px;
}

.btnGroup {
    width: 150px;
    height: 40px;
    border: none;
    background-color: #1f6d17;
    color: #eeeeee;
    border-radius: 2px;
    font-family: 'Roboto', sans-serif;
    font-size: 18px;
    margin-left: 5px;
    box-shadow: 0px 5px 10px 0px rgba(0, 0, 0, 0.5);
}

.btnDis {
    width: 200px;
    height: 150px;
    border: none;
    background-color: #1f6d17;
    color: #eeeeee;
    border-radius: 2px;
    font-family: 'Roboto', sans-serif;
    font-size: 18px;
    margin-left: 5px;
    margin-top: 10px;
    box-shadow: 0px 5px 10px 0px rgba(0, 0, 0, 0.5);
}

.container_btn{
    margin-top: 0.5rem;
    width: 200px;
    display: flex;
    align-items: center;
    justify-content: space-around;
}
</style>
