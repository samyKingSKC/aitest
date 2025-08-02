import { defineStore } from "pinia";

const store = defineStore("store", {
    state: () => ({
    chats:[],
    }),
    actions: {
        setChat(payload) {
            this.chats.push(payload);
        }
    }
})

export default store;