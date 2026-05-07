<template>
    <div class="modal-overlay">
        <div class="modal-content">
            <div class="modal_header">
                <p class="title_page">Форма загрузки занятия</p>
                <button @click="close()" class="close_modal">X</button>
            </div>

            <label class="file-input-wrapper">
                <input type="file" @change="handleFileChange" />
            </label>
            <button @click="add" class="saveModalBtn">Сохранить</button>
        </div>
    </div>
</template>

<script>

export default {
    name: "addLectureModal",
    props: {
        courseId: {
            type: String,
        }
    },
    data() {
        return {
            selectedFile: null,
            fileName: ''
        }
    },
    methods: {
        handleFileChange(event) {
            this.selectedFile = event.target.files[0];
        },

        add() {
            let formData = new FormData();
            formData.append('courseId', this.courseId);
            formData.append('uploadFile', this.selectedFile);
            axios.post('/saveLecture', formData).then((response) => {
                this.$emit('close')
            })
        },

        close(){
            this.$emit('close')
        }
    }
}
</script>

<style scoped>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: white;
    padding: 20px 30px;
    border-radius: 8px;
    max-width: 400px;
    width: 100%;
}

.modal_header{
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.close_modal {
    border: none;
    background-color: white;
    width: 32px;
    height: 32px;
    font-family: "Roboto", sans-serif;
    font-size: 18px;
}
.file-upload-wrapper {
    margin: 20px 0;
}

.custom-file-upload {
    display: inline-block;
    padding: 12px 24px;
    cursor: pointer;
    background-color: #f0f0f0;
    color: #333;
    border: 2px dashed #bbb;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.3s;
}

.custom-file-upload:hover {
    background-color: #e0e0e0;
    border-color: #888;
}

.custom-file-upload input[type="file"] {
    display: none;
}

.saveModalBtn{
    margin-top: 1rem;
    width: 150px;
    height: 50px;
    background-color: #3f3aae;
    border: none;
    color: #ffffff;
    border-radius: 4px;
    font-size: 18px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
</style>
