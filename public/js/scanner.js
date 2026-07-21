console.log("AgriSecure AI Scanner v3 Loaded");

/*
|--------------------------------------------------------------------------
| Elements
|--------------------------------------------------------------------------
*/

const input = document.getElementById("cameraInput");
const openCamera = document.getElementById("openCamera");
const analyzeBtn = document.getElementById("analyzeBtn");

const preview = document.getElementById("preview");
const placeholder = document.getElementById("placeholder");

const loading = document.getElementById("loading");
const idle = document.getElementById("idle");
const result = document.getElementById("result");

/*
|--------------------------------------------------------------------------
| Variables
|--------------------------------------------------------------------------
*/

let selectedFile = null;

/*
|--------------------------------------------------------------------------
| Open Native Camera
|--------------------------------------------------------------------------
*/

openCamera.addEventListener("click", () => {

    input.click();

});

/*
|--------------------------------------------------------------------------
| Image Selected
|--------------------------------------------------------------------------
*/

input.addEventListener("change", function () {

    if (!this.files.length) return;

    selectedFile = this.files[0];

    const reader = new FileReader();

    reader.onload = function (e) {

        preview.src = e.target.result;

        preview.classList.remove("hidden");

        placeholder.classList.add("hidden");

        analyzeBtn.classList.remove("hidden");

    };

    reader.readAsDataURL(selectedFile);

});

/*
|--------------------------------------------------------------------------
| Analyze Button
|--------------------------------------------------------------------------
*/

if (analyzeBtn) {

    analyzeBtn.addEventListener("click", function () {

        alert("Analyze button clicked");

        analyzeCrop();

    });

}

/*
|--------------------------------------------------------------------------
| Analyze Crop
|--------------------------------------------------------------------------
*/

async function analyzeCrop() {

    if (!selectedFile) return;

    loading.classList.remove("hidden");
    idle.classList.add("hidden");

    analyzeBtn.disabled = true;
    analyzeBtn.innerHTML = "Analyzing...";

    const reader = new FileReader();

    reader.onload = async function () {

        try {

            const response = await fetch("/scanner/analyze", {

                method: "POST",

                headers: {

                    "Content-Type": "application/json",

                    "Accept": "application/json",

                    "X-CSRF-TOKEN":
                        document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content

                },

                body: JSON.stringify({

                    image: reader.result

                })

            });

            const data = await response.json();

            loading.classList.add("hidden");
            idle.classList.remove("hidden");

            analyzeBtn.disabled = false;
            analyzeBtn.innerHTML = "🤖 Analyze Crop";

            if (!data.success) {

                result.innerHTML = `

<div class="bg-red-100 border border-red-300 rounded-2xl p-6">

<h2 class="font-bold text-red-700 text-xl">

Scan Failed

</h2>

<p class="mt-3">

${data.message}

</p>

</div>

`;

                return;

            }

            showResult(data.analysis);

        }

        catch (e) {

            console.error(e);

            loading.classList.add("hidden");
            idle.classList.remove("hidden");

            analyzeBtn.disabled = false;
            analyzeBtn.innerHTML = "🤖 Analyze Crop";

            result.innerHTML = `

<div class="bg-red-100 border border-red-300 rounded-2xl p-6">

<h2 class="font-bold text-red-700">

Connection Error

</h2>

<p class="mt-3">

Unable to contact AI server.

</p>

</div>

`;

        }

    };

    reader.readAsDataURL(selectedFile);

}

/*
|--------------------------------------------------------------------------
| Helper
|--------------------------------------------------------------------------
*/

function list(items) {

    if (!items || items.length === 0) {

        return "<li>None</li>";

    }

    return items.map(item => `<li>${item}</li>`).join("");

}

/*
|--------------------------------------------------------------------------
| Show Result
|--------------------------------------------------------------------------
*/

function showResult(ai) {

    result.innerHTML = `

<div class="bg-white rounded-3xl shadow-xl p-8">

<h2 class="text-3xl font-bold mb-6">

🌿 AI Diagnosis

</h2>

<div class="grid md:grid-cols-2 gap-6">

<div>

<p><strong>Crop:</strong> ${ai.crop_name}</p>

<p><strong>Status:</strong> ${ai.healthy ? "🟢 Healthy" : "🔴 Diseased"}</p>

<p><strong>Disease:</strong> ${ai.disease}</p>

<p><strong>Confidence:</strong> ${ai.confidence}%</p>

<p><strong>Severity:</strong> ${ai.severity}</p>

</div>

<div>

<h3 class="font-bold mb-2">

Symptoms

</h3>

<ul class="list-disc ml-5">

${list(ai.symptoms)}

</ul>

</div>

</div>

<hr class="my-6">

<h3 class="font-bold text-green-700">

Treatment

</h3>

<ul class="list-disc ml-5">

${list(ai.treatment)}

</ul>

<hr class="my-6">

<h3 class="font-bold text-blue-700">

Prevention

</h3>

<ul class="list-disc ml-5">

${list(ai.prevention)}

</ul>

<hr class="my-6">

<h3 class="font-bold text-orange-700">

Fertilizer

</h3>

<ul class="list-disc ml-5">

${list(ai.fertilizer)}

</ul>

<p class="mt-6">

<strong>Irrigation:</strong>

${ai.irrigation}

</p>

<p class="mt-4">

<strong>Notes:</strong>

${ai.notes}

</p>

</div>

`;

}