<!DOCTYPE html>
<html>
<head>
    <title>AI Consultation</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white text-center">

<div class="container mt-5">
    <h2>💬 AI Emotional Support</h2>
    <p class="mt-3">I'm here for you. Tell me what's bothering you ❤️</p>

    <textarea id="userMessage"
              class="form-control mt-3"
              rows="5"
              placeholder="Type your feelings..."></textarea>

    <button id="consultBtn" class="btn btn-danger mt-3">
        Start Consultation
    </button>

    <div id="aiResponse" class="mt-4"></div>
</div>

<script>
document.getElementById("consultBtn").addEventListener("click", function () {

    let message = document.getElementById("userMessage").value.trim();

    if (message === "") {
        alert("Please enter your feelings first.");
        return;
    }

    fetch("{{ url('/ai-chat') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            "Accept": "application/json"
        },
        body: JSON.stringify({ message: message })
    })
    .then(async response => {

        if (!response.ok) {
            let text = await response.text();
            throw new Error("Server Error: " + response.status + " - " + text);
        }

        return response.json();
    })
    .then(data => {

        document.getElementById("aiResponse").innerHTML =
            `<div class="alert alert-success text-start">
                ${data.reply}
            </div>`;

        // ✅ After AI reply → wait 10 seconds → recheck emotion
        setTimeout(() => {
            requestCameraAccess();
        }, 10000);

    })
    .catch(error => {
        console.error("Full Error:", error);
        document.getElementById("aiResponse").innerHTML =
            `<div class="alert alert-danger text-start">
                ${error.message}
            </div>`;
    });

});


// =====================================
// CAMERA RE-CHECK SYSTEM
// =====================================

function requestCameraAccess(){

    const modal = document.createElement("div");
    modal.id = "cameraConsentModal";

    modal.innerHTML = `
        <div style="
            position:fixed;
            inset:0;
            background:rgba(0,0,0,.75);
            display:flex;
            justify-content:center;
            align-items:center;
            z-index:9999;
        ">
            <div style="
                background:#111827;
                padding:30px;
                border-radius:20px;
                text-align:center;
                width:380px;
                color:white;
            ">
                <h4 style="margin-bottom:15px;">
                    Emotion Re-Check Required 📷
                </h4>

                <p style="font-size:14px; opacity:.8; margin-bottom:20px;">
                    To measure your emotional improvement,
                    we need temporary camera access.
                    No images are stored or shared.
                </p>

                <div style="display:flex; justify-content:space-around;">
                    <button onclick="approveCamera()"
                        style="padding:10px 20px; border:none; border-radius:10px; background:#22c55e; color:white;">
                        Allow
                    </button>

                    <button onclick="denyCamera()"
                        style="padding:10px 20px; border:none; border-radius:10px; background:#ef4444; color:white;">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    `;

    document.body.appendChild(modal);
}

function approveCamera(){
    document.getElementById("cameraConsentModal").remove();
    startEmotionRecheck();
}

function denyCamera(){
    document.getElementById("cameraConsentModal").remove();
}


async function startEmotionRecheck(){

    try{

        const stream = await navigator.mediaDevices.getUserMedia({ video: true });

        const video = document.createElement("video");
        video.srcObject = stream;
        video.autoplay = true;
        video.style.display = "none";
        document.body.appendChild(video);

        setTimeout(async () => {

            const canvas = document.createElement("canvas");
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            const ctx = canvas.getContext("2d");
            ctx.drawImage(video, 0, 0);

            const imageData = canvas.toDataURL("image/jpeg");

            stream.getTracks().forEach(track => track.stop());
            video.remove();

            const response = await fetch("/detect-emotion-from-image", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ image: imageData })
            });

            const result = await response.json();

            if(result.emotion){
                sendFinalEmotion(result.emotion);
            }

        }, 3000);

    }catch(error){
        alert("Camera access denied.");
    }
}


function sendFinalEmotion(emotion){

    fetch('/final-emotion-check',{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
        },
        body:JSON.stringify({emotion:emotion})
    })
    .then(res=>res.json())
    .then(data=>{

        if(data.improved){
            alert("Great! Your emotional state has improved ❤️");
            window.location.href = "{{ route('user_dashboard') }}";
        }else{
            alert("We recommend more relaxation content or extended support.");
        }

    });
}
</script>

</body>
</html>