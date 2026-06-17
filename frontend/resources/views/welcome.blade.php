<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Prompt Corrector</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <style>
            body {
                font-family: ui-sans-serif, system-ui, sans-serif;
                background: #f8fafc;
                margin: 0;
                padding: 0;
            }
        </style>
    @endif
</head>
<body class="bg-slate-50 text-slate-900">

<div class="mx-auto max-w-7xl px-6 py-10">

    <div class="rounded-2xl bg-white p-8 shadow-lg">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold">
                AI Prompt Corrector
            </h1>

            <p class="mt-2 text-slate-500">
                Enter an incorrect prompt and let AI rewrite it properly.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">

          {{-- LEFT --}}
          <div>
              <div class="mb-2 h-10 flex items-center">
                  <label class="text-sm font-semibold text-slate-700">
                      Original Prompt
                  </label>
              </div>

              <textarea
                  id="contentInput"
                  rows="14"
                  class="w-full rounded-xl border border-slate-300 p-4 focus:border-sky-500 focus:outline-none"
              ></textarea>
          </div>

          {{-- RIGHT --}}
          <div>
              <div class="mb-2 h-10 flex items-center justify-between">
                  <label class="text-sm font-semibold text-slate-700">
                      Corrected Prompt
                  </label>

                  <button
                      id="speakButton"
                      type="button"
                      class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-500"
                  >
                      🔊 Speak
                  </button>
              </div>

              <textarea
                  id="correctedOutput"
                  rows="14"
                  readonly
                  class="w-full rounded-xl border border-slate-300 bg-slate-50 p-4"
              ></textarea>
          </div>

        </div>

        <div class="mt-6 flex items-center gap-4">

            <button
                id="processButton"
                type="button"
                class="inline-flex items-center rounded-lg bg-sky-600 px-5 py-3 font-semibold text-white hover:bg-sky-500 disabled:cursor-not-allowed disabled:opacity-60"
            >

                <svg
                    id="buttonSpinner"
                    class="mr-2 hidden h-4 w-4 animate-spin"
                    viewBox="0 0 24 24"
                >
                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"
                        fill="none"
                    ></circle>

                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                    ></path>
                </svg>

                <span id="buttonText">
                    Fix Prompt
                </span>
            </button>

            <p
                id="statusMessage"
                class="text-sm text-slate-500"
            ></p>

        </div>

    </div>

</div>

<script>

const backendBase = '{{ env('BACKEND_API_URL', '') }}';
const apiUrl = backendBase + '/api/process-content';

const contentInput = document.getElementById('contentInput');
const correctedOutput = document.getElementById('correctedOutput');

const processButton = document.getElementById('processButton');
const buttonText = document.getElementById('buttonText');
const buttonSpinner = document.getElementById('buttonSpinner');

const statusMessage = document.getElementById('statusMessage');
const speakButton = document.getElementById('speakButton');

function showError(message) {

    statusMessage.textContent = message;

    statusMessage.classList.remove('text-slate-500');
    statusMessage.classList.add('text-red-600');
}

function showSuccess(message) {

    statusMessage.textContent = message;

    statusMessage.classList.remove('text-red-600');
    statusMessage.classList.add('text-green-600');
}

processButton.addEventListener('click', async () => {

    const content = contentInput.value.trim();

    if (!content) {
        showError('Please enter a prompt.');
        return;
    }

    processButton.disabled = true;

    buttonSpinner.classList.remove('hidden');
    buttonText.textContent = 'Processing...';

    statusMessage.textContent = 'AI is fixing your prompt...';

    try {

        const response = await fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                content: content
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Request failed');
        }

        correctedOutput.value =
            data.corrected ||
            data.output ||
            data.raw ||
            '';

        showSuccess('Prompt corrected successfully.');

    } catch (error) {

        console.error(error);

        showError(
            error.message ||
            'Failed to process prompt.'
        );

    } finally {

        processButton.disabled = false;

        buttonSpinner.classList.add('hidden');
        buttonText.textContent = 'Fix Prompt';
    }
});

speakButton.addEventListener('click', () => {

    const text = correctedOutput.value.trim();

    if (!text) {
        showError('No corrected prompt to read.');
        return;
    }

    speechSynthesis.cancel();

    const utterance = new SpeechSynthesisUtterance(text);

    utterance.lang = 'en-US';
    utterance.rate = 1;
    utterance.pitch = 1;

    speechSynthesis.speak(utterance);
});

</script>

</body>
</html>