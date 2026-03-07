<!DOCTYPE html>
<html>
<head>
    <title>Detect Emotion</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5">
    <h3>📷 Detect Your Emotion</h3>

    <input type="file" id="imageInput" class="form-control mb-3">

    <button onclick="detectEmotion()" class="btn btn-danger">
        Detect Emotion
    </button>
</div>

<script>
function detectEmotion() {

    let fileInput = document.getElementById("imageInput");

    if(fileInput.files.length === 0) {
        alert("Please select an image.");
        return;
    }

    let formData = new FormData();
    formData.append("image", fileInput.files[0]);

    fetch('/detect-emotion', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        let detectedEmotion = data.emotion;

        fetch('/saveEmotion', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                emotion: detectedEmotion
            })
        })
        .then(res => res.json())
        .then(() => {
            window.location.href = "/diary/create";
        });

    });
}
</script>

</body>
</html>
