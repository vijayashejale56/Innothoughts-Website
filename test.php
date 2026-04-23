<?php
// index.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Hospital Voice → Text</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    body {
      font-family: system-ui, -apple-system, Roboto, "Segoe UI", Arial;
      padding: 20px;
      background: #f7fafc;
      color: #111;
    }
    .container {
      max-width: 700px;
      margin: 0 auto;
    }
    h1 {
      margin-bottom: 10px;
    }
    .box {
      position: relative;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
      padding: 12px;
      margin-bottom: 20px;
    }
    textarea {
      width: 100%;
      height: 200px;
      border: 1px solid #e6e6e6;
      padding: 10px;
      border-radius: 6px;
      resize: vertical;
      font-size: 14px;
    }
    .mic {
      position: absolute;
      right: 0px;
      bottom: 45px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 25px;
      height: 25px;
      border-radius: 50%;
      background: #e0d8d8;
      color: white;
      font-size: 12px;
      cursor: pointer;
      user-select: none;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
      transition: all 0.2s;
    }
    .mic:hover {
      transform: scale(1.05);
    }
    .mic.recording {
      background: #10b981;
      animation: pulse 1s infinite;
    }
    @keyframes pulse {
      0% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6);
      }
      70% {
        box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
      }
      100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
      }
    }
    .status {
      font-size: 13px;
      color: #555;
      margin-top: 6px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Hospital Voice → Text</h1>
    <p class="note">
      Click the mic icon to start speaking. Your voice will be converted into text inside the box.
    </p>

    <div class="box" id="box1">
      <textarea id="mainText" placeholder="Speak here..."></textarea>
      <div class="mic" id="box1-mic">🎤</div>
      <div class="status" id="box1-status">idle</div>
    </div>
  </div>

<script>
const mic = document.getElementById('box1-mic');
const textArea = document.getElementById('mainText');
const status = document.getElementById('box1-status');

let recorderState = {
  recognition: null,
  usingWebSpeech: false,
  mediaRecorder: null,
  audioChunks: [],
  audioBlob: null,
  recordedUrl: null,
  isRecording: false
};

mic.addEventListener('click', async () => {
  if (!recorderState.isRecording) {
    status.textContent = 'starting...';
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (SpeechRecognition) {
      try {
        const recognition = new SpeechRecognition();
        recognition.lang = 'en-IN';
        recognition.interimResults = true;
        recognition.maxAlternatives = 1;
        recognition.continuous = true;

        recognition.onresult = (evt) => {
          let interim = '';
          let final = '';
          for (let i = evt.resultIndex; i < evt.results.length; ++i) {
            const res = evt.results[i];
            if (res.isFinal) final += res[0].transcript;
            else interim += res[0].transcript;
          }
          textArea.value = (textArea.value + ' ' + correctMedicalTerms(final)).trim();
          status.textContent = interim ? 'listening — ' + interim : 'listening';
        };

        recognition.onerror = (e) => {
          status.textContent = 'error: ' + (e.error || 'unknown');
          stopWebSpeech();
        };
        recognition.onend = () => {
          status.textContent = 'stopped';
          mic.classList.remove('recording');
          recorderState.isRecording = false;
        };
        function stopWebSpeech() {
          try { recognition.stop(); } catch(e){}
        }

        recognition.start();
        recorderState.recognition = recognition;
        recorderState.usingWebSpeech = true;
        recorderState.isRecording = true;
        mic.classList.add('recording');
        status.textContent = 'listening (browser)';
      } catch (e) {
        startMediaRecorder();
      }
    } else {
      startMediaRecorder();
    }
  } else {
    if (recorderState.usingWebSpeech && recorderState.recognition) {
      try { recorderState.recognition.stop(); } catch(e){}
      recorderState.isRecording = false;
      mic.classList.remove('recording');
      status.textContent = 'stopped (browser)';
    } else if (recorderState.mediaRecorder) {
      recorderState.mediaRecorder.stop();
      recorderState.isRecording = false;
      mic.classList.remove('recording');
      status.textContent = 'processing audio...';
    }
  }
});

async function startMediaRecorder() {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ audio:true });
    const mediaRecorder = new MediaRecorder(stream);
    recorderState.mediaRecorder = mediaRecorder;
    recorderState.audioChunks = [];

    mediaRecorder.ondataavailable = (e) => {
      if (e.data && e.data.size) recorderState.audioChunks.push(e.data);
    };
    mediaRecorder.onstart = () => {
      recorderState.isRecording = true;
      mic.classList.add('recording');
      status.textContent = 'recording (local)...';
    };
    mediaRecorder.onstop = async () => {
      recorderState.audioBlob = new Blob(recorderState.audioChunks, { type: 'audio/webm' });
      try {
        status.textContent = 'uploading audio...';
        const fd = new FormData();
        fd.append('audio', recorderState.audioBlob, `speech.webm`);
        fd.append('lang', 'en-IN');
        const resp = await fetch('speech.php', { method:'POST', body:fd });
        const json = await resp.json();
        if (json.ok) {
          textArea.value = (textArea.value + ' ' + correctMedicalTerms(json.text || '')).trim();
          status.textContent = 'done';
        } else {
          status.textContent = 'failed: ' + (json.error || 'unknown');
        }
      } catch (e) {
        status.textContent = 'upload/transcribe error';
      }
    };
    mediaRecorder.start();
  } catch (err) {
    status.textContent = 'mic not available';
  }
}

// 🩺 Auto-correct medical terms
function correctMedicalTerms(text) {
  const corrections = {
    'files': 'piles',
    'fishers': 'fissures',
    'fisher': 'fissure',
    'hemroids': 'hemorrhoids',
    'hemoroids': 'hemorrhoids',
    'hemmorhoids': 'hemorrhoids',
    'anal fisher': 'anal fissure',
    'analfisher': 'anal fissure',
    'viscer': 'fissure',
    'lazer': 'laser',
    'sirgery': 'surgery'
  };
  let corrected = text;
  for (let wrong in corrections) {
    const pattern = new RegExp(`\\b${wrong}\\b`, 'gi');
    corrected = corrected.replace(pattern, corrections[wrong]);
  }
  return corrected;
}
</script>
</body>
</html>
