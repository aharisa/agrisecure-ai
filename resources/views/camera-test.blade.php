<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0;background:#000;">

<video
    id="camera"
    autoplay
    playsinline
    muted
    style="width:100%;height:100vh;object-fit:cover;">
</video>

<script>
async function start(){

    try{

        const stream = await navigator.mediaDevices.getUserMedia({

            video:{
                facingMode:"environment"
            },

            audio:false

        });

        document.getElementById("camera").srcObject = stream;

        await document.getElementById("camera").play();

        alert("Camera Started");

    }catch(e){

        alert(e.name + "\n" + e.message);

    }

}

start();
</script>

</body>
</html>