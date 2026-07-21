console.log("AgriSecure AI Loaded");

/*
|--------------------------------------------------------------------------
| Elements
|--------------------------------------------------------------------------
*/

const form = document.getElementById("chatForm");
const messageInput = document.getElementById("message");
const messages = document.getElementById("messages");
const typing = document.getElementById("typing");
const sendBtn = document.getElementById("sendBtn");

if (!form || !messageInput || !messages) {

    console.error("Missing chat elements.");

}

/*
|--------------------------------------------------------------------------
| Scroll
|--------------------------------------------------------------------------
*/

function scrollBottom() {

    messages.scrollTop = messages.scrollHeight;

}

/*
|--------------------------------------------------------------------------
| User Bubble
|--------------------------------------------------------------------------
*/

function addUserMessage(text) {

    const wrapper = document.createElement("div");

    wrapper.className = "flex justify-end";

    wrapper.innerHTML = `

        <div class="bg-green-600 text-white rounded-2xl px-5 py-4 max-w-2xl shadow whitespace-pre-wrap">

            ${escapeHtml(text)}

        </div>

    `;

    messages.appendChild(wrapper);

    scrollBottom();

}

/*
|--------------------------------------------------------------------------
| AI Bubble
|--------------------------------------------------------------------------
*/

function createAIBubble() {

    const wrapper = document.createElement("div");

    wrapper.className = "flex justify-start";

    wrapper.innerHTML = `

        <div class="bg-white border rounded-2xl px-5 py-4 max-w-2xl shadow">

            <span class="typing-text"></span>

            <span class="cursor">▌</span>

        </div>

    `;

    messages.appendChild(wrapper);

    scrollBottom();

    return wrapper.querySelector(".typing-text");

}

/*
|--------------------------------------------------------------------------
| Typing Effect
|--------------------------------------------------------------------------
*/

async function typeWriter(element, text) {

    element.textContent = "";

    for (let i = 0; i < text.length; i++) {

        element.textContent += text.charAt(i);

        scrollBottom();

        await new Promise(resolve => setTimeout(resolve, 12));

    }

    const cursor =
        element.parentElement.querySelector(".cursor");

    if (cursor) {

        cursor.remove();

    }

}

/*
|--------------------------------------------------------------------------
| Escape HTML
|--------------------------------------------------------------------------
*/

function escapeHtml(text) {

    const div = document.createElement("div");

    div.innerText = text;

    return div.innerHTML;

}

/*
|--------------------------------------------------------------------------
| Loading
|--------------------------------------------------------------------------
*/

function startThinking() {

    typing.classList.remove("hidden");

    sendBtn.disabled = true;

    sendBtn.innerHTML = "Thinking...";

}

function stopThinking() {

    typing.classList.add("hidden");

    sendBtn.disabled = false;

    sendBtn.innerHTML = "Send";

}



/*
|--------------------------------------------------------------------------
| AI Voice Output
|--------------------------------------------------------------------------
*/

let speechEnabled = true;

function speak(text) {

    if (!speechEnabled) return;

    if (!("speechSynthesis" in window)) return;

    window.speechSynthesis.cancel();

    const utterance = new SpeechSynthesisUtterance(text);

    utterance.lang = "en-US";

    utterance.rate = 1;

    utterance.pitch = 1;

    utterance.volume = 1;

    window.speechSynthesis.speak(utterance);

}
/*
|--------------------------------------------------------------------------
| Send Message
|--------------------------------------------------------------------------
*/

form.addEventListener("submit", async function (e) {

    e.preventDefault();

    const text = messageInput.value.trim();

    if (!text) return;

    addUserMessage(text);

    messageInput.value = "";

    startThinking();

    const aiBubble = createAIBubble();

    try {

        const response = await fetch(form.action || window.location.origin + "/ai", {

            method: "POST",

            headers: {

                "Content-Type": "application/json",

                "Accept": "application/json",

                "X-CSRF-TOKEN":
                    document
                        .querySelector(
                            'meta[name="csrf-token"]'
                        )
                        .content

            },

            body: JSON.stringify({

                message: text

            })

        });

        if (!response.ok) {

            throw new Error("Server Error");

        }

        const data = await response.json();

        stopThinking();

        if (!data.success) {

            throw new Error(data.message);

        }

 await typeWriter(aiBubble, data.message);

speak(data.message);

    }

    catch (error) {

    stopThinking();

    console.error(error);

    aiBubble.parentElement.innerHTML = `
        <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-4">
            <strong>Connection Failed</strong><br>
            ${error.message}
        </div>
    `;

}

});

/*
|--------------------------------------------------------------------------
| Enter Key
|--------------------------------------------------------------------------
*/

messageInput.addEventListener("keydown", function(e){

    if(e.key==="Enter" && !e.shiftKey){

        e.preventDefault();

        form.requestSubmit();

    }

});

/*
|--------------------------------------------------------------------------
| Voice Input
|--------------------------------------------------------------------------
*/

const voiceBtn = document.getElementById("voiceBtn");

if (voiceBtn) {

    const SpeechRecognition =
        window.SpeechRecognition ||
        window.webkitSpeechRecognition;

    if (SpeechRecognition) {

        const recognition = new SpeechRecognition();

        recognition.lang = "en-US";

        recognition.interimResults = true;

        recognition.continuous = false;

        let listening = false;

        voiceBtn.addEventListener("click", () => {

            if (!listening) {

                recognition.start();

            } else {

                recognition.stop();

            }

        });

        recognition.onstart = () => {

            listening = true;

            voiceBtn.innerHTML = "🔴";

            voiceBtn.classList.remove("bg-green-600");

            voiceBtn.classList.add("bg-red-600");

        };

        recognition.onresult = (event) => {

            let transcript = "";

            for (
                let i = event.resultIndex;
                i < event.results.length;
                i++
            ) {

                transcript += event.results[i][0].transcript;

            }

            messageInput.value = transcript;

        };

        recognition.onend = () => {

            listening = false;

            voiceBtn.innerHTML = "🎤";

            voiceBtn.classList.remove("bg-red-600");

            voiceBtn.classList.add("bg-green-600");

        };

        recognition.onerror = (e) => {

            console.log(e);

            listening = false;

            voiceBtn.innerHTML = "🎤";

            voiceBtn.classList.remove("bg-red-600");

            voiceBtn.classList.add("bg-green-600");

        };

    } else {

        voiceBtn.style.display = "none";

        console.log("Speech Recognition not supported.");

    }

}

/*
|--------------------------------------------------------------------------
| Speaker Toggle
|--------------------------------------------------------------------------
*/

const speakerBtn = document.getElementById("speakerBtn");

if (speakerBtn) {

    speakerBtn.addEventListener("click", () => {

        speechEnabled = !speechEnabled;

        if (speechEnabled) {

            speakerBtn.innerHTML = "🔊";

            speakerBtn.classList.remove("bg-gray-600");

            speakerBtn.classList.add("bg-blue-600");

        } else {

            window.speechSynthesis.cancel();

            speakerBtn.innerHTML = "🔇";

            speakerBtn.classList.remove("bg-blue-600");

            speakerBtn.classList.add("bg-gray-600");

        }

    });

}