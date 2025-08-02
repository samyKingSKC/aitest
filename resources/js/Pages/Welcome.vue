<!-- 
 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
-->

<template>
    <div class="ct w-[70vw]  max-md:w-[100vw]  mx-auto h-[100vh] overflow-y-scroll flex flex-col justify-between">
        <h1 class="welcome">Developed by kingsley samuel</h1>
        <div class="flex-grow overflow-y-scroll screen relative" >
            <div
                :class="chats.class"
                v-for="(chats, index) in mystore.chats"
                :key="index"
            >
                <div class="break-words child">
                  <div class="w-[100%] h-[200px] m-[10px] max-w-[200px] mx-auto rounded bg-black" v-if="chats.child.image">
                    <img :src="chats.child.image" alt="" class=" w-full h-full block rounded">
                  </div>

                    {{ chats.child.text }}
                </div>
            </div>
            <div
                class="aimessage absolute bottom-0 "
              v-if="responseloading"
            >
                <div class="break-words child bg-black max-w-[200px] fademe " style="padding: 20px;">
                 

                </div>
            </div>
        </div>







        
        <div class="relative lt">
            <div class="absolute previewupload hidden top-[-250px] w-[250px] max-md:w-[100%] min-m h-[250px] rounded-t-2xl bg-black">
                <img src="/img/upload.png" alt="" class="block w-full h-full imgdisplay  rounded-t-2xl">
            </div>
            <label for="imagefile" class="imglabel">
                <div class="absolute top-[-1.2cm] w-[1.2cm] h-[1.2cm] rounded-full bg-black">
                <img src="/img/upload.png" alt="" class="block w-full h-full">
            </div> 
            </label>
            <input @input="uploadimage($event)" type="file" name="upload" class="hidden" id="imagefile">
            
            <textarea
                @input="mychatdisplay"
                v-model="chatdata.text"
                name=""
                id=""
                class="text-black textarea"
            ></textarea>
            <button class="bt1" @click="sendrequest">send</button>
        
       


            
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { usePage } from "@inertiajs/vue3";
import store from "@/Sttore/store";

const mystore = store();

const page = usePage();

const chatdata = ref({ text: "" });
const responseloading = ref(false);


const mychatdisplay=() => {
    console.log(chatdata.value.text);
}
const imagefile = ref('')
const uploadimage = (e) => {
    if (e.target.files.length > 0) {
        let image = URL.createObjectURL(e.target.files[0])
        document.querySelector('.imgdisplay').src=image
        document.querySelector('.imglabel').classList.add('hidden')
        document.querySelector('.previewupload').classList.remove('hidden')
        imagefile.value = e.target.files[0]
    }
}



const sendrequest = async () => {
         document.querySelector('.screen').scrollTo({
                top:  document.querySelector('.screen').scrollHeight,
                behavior: "smooth",
            });
    if (chatdata.value.text != "" && imagefile.value == '') {
        let mynewmessage = {
            class: "mymessage",
            child: {
                class: "child",
                text: chatdata.value.text,
            },
        };

        mystore.setChat(mynewmessage);

        
       

        try {
            responseloading.value = true;
             const data = {
                    text: chatdata.value.text,
                    image:imagefile.value
                }
           const request = await fetch("/aitext", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    X_CSRF_TOKEN: page.props.csrf,
                },
                body: JSON.stringify(data),
            });

              console.log(data)

            const response = await request.json();

            console.log("response", response);
            if (response.data) {
                let mynewmessage = {
                    class: "aimessage",
                    child: {
                        class: "child",
                        text: response.data.text,
                    },
                }
              responseloading.value = false;

                mystore.setChat(mynewmessage);

            }
            else if (response.error) {
                console.error("Error:", response.error);
            }

            
           
               document.querySelector('.screen').scrollTo({
                top:  document.querySelector('.screen').scrollHeight,
                behavior: "smooth",
            }); 

                    chatdata.value.text = "";

        } catch (error) {
            console.log("error occurred", error);
        } finally {
        }
    }
    else if (chatdata.value.text != "" && imagefile.value != '') {
         document.querySelector('.previewupload').classList.add('hidden')
         document.querySelector('.imglabel').classList.remove('hidden')

        let image = URL.createObjectURL(imagefile.value)
        let mynewmessage = {
            class: "mymessage",
            child: {
                class: "child",
                text: chatdata.value.text,
                image:image
            },
        };

        mystore.setChat(mynewmessage);

        
       
       

        try {
           

            responseloading.value = true;
           let data = new FormData()
            data.append("text", chatdata.value.text);
            data.append("image", imagefile.value);
            console.log("data", data);
             const request = await fetch("/aitext", {
                method: "POST",
                headers: {
                    X_CSRF_TOKEN: page.props.csrf,
                },
                body: data,
            });

            console.log(data)
            const response = await request.json();

            console.log("response", response);
            if (response.data) {
                   let mynewmessage = {
                class: "aimessage",
                child: {
                    class: "child",
                    text: response.data.text,
                    image: response.data.image_url ? response.data.image_url : null,
                },
            };


            responseloading.value = false;
                mystore.setChat(mynewmessage);
            
            }
            else if(response.error){
                

            }
         
               document.querySelector('.screen').scrollTo({
                top:  document.querySelector('.screen').scrollHeight,
                behavior: "smooth",
               }); 
             chatdata.value.text = "";
            imagefile.value = '';

        } catch (error) {
            console.log("error occurred", error);
        } finally {
        }
    }
};
</script>
<style scoped>
*{
    scrollbar-width: none;
}
.fademe{
    animation: leodingresponse linear infinite 2s;
}
@keyframes leodingresponse {
    0% {
        opacity: 0;
    }
    50% {
        opacity: 1;
    }
    100% {
        opacity: 0;
    }
    
}
.bt1 {
    text-transform: capitalize;
    padding: 10px;
}
.textarea {
    height: 1cm;
    flex-grow: 1;
    padding: 10px;
    outline: none;
    border: 2px solid gray;
}
.screen {
    background-color: gray;
    flex-grow: 1;
}
.welcome {
    padding: 0px 5vw;
    text-align: center;
}
.ct {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100vh;
}
.lt {
    display: flex;
}
.mymessage {
    width: 100%;
    display: flex;
    justify-content: flex-end;
}
.mymessage .child {
    width: 50%;
    background-color: black;
    padding: 10px;
    margin: 10px;
    border-radius: 10px 10px 0px 10px;
}
.aimessage {
    width: 100%;
    display: flex;
    justify-content: flex-start;
}
.aimessage .child {
    width: 50%;
    background-color: black;
    padding: 10px;
    margin: 10px;
    border-radius: 10px 10px 10px 0px;
}
</style>
