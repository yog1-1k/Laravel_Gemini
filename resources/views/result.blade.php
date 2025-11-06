<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gemini Prompt</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f7f8fa;
      color: #333;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
      padding-top: 50px;
      background: url('/img/pp.jpg');
      background-size: cover;

    }

    h1 {
      font-weight: 600;
      color: #fff;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
      width: 400px;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    textarea {
      resize: none;
      height: 120px;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 10px;
      font-size: 16px;
      outline: none;
    }

    button {
      background: linear-gradient(135deg, #ef233c, #ffb703);
      border: none;
      color: white;
      padding: 12px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      font-size: 16px;
      transition: 0.3s;
    }

    button:hover {
      transform: scale(1.03);
    }

    .response-container {
      margin-top: 30px;
      width: 80%;
      max-width: 700px;
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* === Loading Overlay === */
    .loading-overlay {
      position: fixed;
      inset: 0;
      background: rgba(255, 255, 255, 0.9);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      visibility: hidden;
      opacity: 0;
      transition: all 0.4s ease;
      backdrop-filter: blur(6px);
    }

    .loading-overlay.active {
      visibility: visible;
      opacity: 1;
    }

    .loading-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
      animation: fadeInUp 0.6s ease forwards;
    }

    .dot {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      background: linear-gradient(135deg, #ef233c, #ffb703);
      margin: 0 5px;
      animation: pulse 1.2s infinite ease-in-out;
    }

    .dot:nth-child(1) { animation-delay: 0s; }
    .dot:nth-child(2) { animation-delay: 0.2s; }
    .dot:nth-child(3) { animation-delay: 0.4s; }

    .loading-box p {
      font-size: 18px;
      color: #2b2d42;
      opacity: 0.85;
      transition: all 0.4s ease;
    }

    .loading-box.done .dot {
      display: none;
    }

    .loading-box.done p {
      color: #1b5e20;
      font-weight: 600;
      font-size: 20px;
    }

    .loading-box.done::after {
      content: "✨";
      font-size: 40px;
      animation: pop 0.5s ease;
    }

    @keyframes pulse {
      0%, 80%, 100% { transform: scale(0.9); opacity: 0.6; }
      40% { transform: scale(1.2); opacity: 1; }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pop {
      0% { transform: scale(0.5); opacity: 0; }
      80% { transform: scale(1.1); opacity: 1; }
      100% { transform: scale(1); }
    }
  </style>
</head>
<body>

  <h1>💬 Tanya MyGemini</h1>

    <form id="promptForm" action="{{ route('gemini.ask.post') }}" method="POST">
  @csrf
  <textarea id="promptInput" name="prompt" placeholder="Ketik atau ucapkan pertanyaan Anda..." style="resize:none;height:120px;"></textarea>

  <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap: wrap;">
    <!-- Tombol Voice -->
    <button type="button" id="voiceBtn"
      style="flex:1; background:#0077b6; color:white; padding:10px 15px; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
      🎙️ Gunakan Suara
    </button>

    <!-- Tombol Clear -->
    <button type="button" id="clearBtn"
      style="flex:1; background:#6c757d; color:white; padding:10px 15px; border:none; border-radius:8px; cursor:pointer; font-weight:500;">
      🧹 Hapus Prompt
    </button>

    <!-- Tombol Kirim -->
    <button type="submit"
      style="flex:1; background:linear-gradient(135deg,#ef233c,#ffb703); border:none; color:white; padding:10px 15px; border-radius:8px; cursor:pointer; font-weight:600;">
      ✉️ Kirim Prompt
    </button>
  </div>
</form>
<script>
  const voiceBtn = document.getElementById('voiceBtn');
  const promptInput = document.getElementById('promptInput');

  if ('webkitSpeechRecognition' in window) {
    const recognition = new webkitSpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'id-ID';

    recognition.onstart = () => {
      voiceBtn.textContent = "🎤 Mendengarkan...";
      voiceBtn.style.background = "#ffb703";
    };

    recognition.onresult = (event) => {
      const transcript = event.results[0][0].transcript;
      promptInput.value = transcript;
      voiceBtn.textContent = "✅ Suara Ditangkap";
      voiceBtn.style.background = "#2a9d8f";
    };

    recognition.onerror = (event) => {
      console.error("Speech Recognition Error:", event.error);
      let msg = "";
      switch (event.error) {
        case "not-allowed":
          msg = "❌ Izin mikrofon ditolak. Izinkan mic di browser Anda.";
          break;
        case "no-speech":
          msg = "🔇 Tidak ada suara terdeteksi.";
          break;
        case "network":
          msg = "🌐 Koneksi bermasalah.";
          break;
        default:
          msg = "⚠️ Gagal mendengarkan (" + event.error + ")";
      }
      voiceBtn.textContent = msg;
      voiceBtn.style.background = "#d62828";
    };

    recognition.onend = () => {
      setTimeout(() => {
        voiceBtn.textContent = "🎙️ Gunakan Suara";
        voiceBtn.style.background = "#0077b6";
      }, 1500);
    };

    voiceBtn.addEventListener("click", () => recognition.start());
  } else {
    voiceBtn.textContent = "🎤 Tidak Didukung di Browser Ini";
    voiceBtn.disabled = true;
    voiceBtn.style.background = "#888";
  }
</script>




  @if(!empty($response))
    <div class="response-container gemini-response">
      <h2>Hasil dari Gemini:</h2>
      <p>{!! nl2br(e($response)) !!}</p>
    </div>
  @endif

  <!-- Loading Overlay -->
  <div class="loading-overlay" id="loadingOverlay">
    <div class="loading-box" id="loadingBox">
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
      <p id="loadingText">Gemini sedang berpikir...</p>
    </div>
  </div>

  <script>
    const form = document.getElementById('promptForm');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const loadingBox = document.getElementById('loadingBox');
    const loadingText = document.getElementById('loadingText');

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      loadingOverlay.classList.add('active');
      loadingBox.classList.remove('done');
      loadingText.textContent = "Gemini sedang berpikir...";
      setTimeout(() => {
        form.submit();
      }, 300);
    });

    // Jika halaman berisi hasil dari Gemini, tampilkan "Selesai" sebelum menghilang
    window.addEventListener('load', () => {
      const response = document.querySelector('.gemini-response');
      if (response) {
        loadingOverlay.classList.add('active');
        setTimeout(() => {
          loadingBox.classList.add('done');
          loadingText.textContent = "Selesai!";
        }, 400);

        setTimeout(() => {
          loadingOverlay.classList.remove('active');
        }, 1400);
      }
    });
  </script>
  <script>
  // === Voice Input ===
  const voiceBtn = document.getElementById('voiceBtn');
  const promptInput = document.getElementById('promptInput');
  let recognition;
  let listening = false;

  if ('webkitSpeechRecognition' in window) {
    recognition = new webkitSpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'id-ID'; // Bahasa Indonesia

    recognition.onstart = function() {
      listening = true;
      voiceBtn.textContent = "🎤 Mendengarkan...";
      voiceBtn.style.background = "#ffb703";
    };

    recognition.onresult = function(event) {
      const transcript = event.results[0][0].transcript;
      promptInput.value = transcript;
      voiceBtn.textContent = "✅ Suara Ditangkap";
      voiceBtn.style.background = "#2a9d8f";
    };

    recognition.onerror = function() {
      voiceBtn.textContent = "❌ Error";
      voiceBtn.style.background = "#d62828";
    };

    recognition.onend = function() {
      listening = false;
      setTimeout(() => {
        voiceBtn.textContent = "🎙️ Gunakan Suara";
        voiceBtn.style.background = "#0077b6";
      }, 2000);
    };
  } else {
    voiceBtn.textContent = "❌ Browser tidak mendukung suara";
    voiceBtn.disabled = true;
  }

  voiceBtn.addEventListener('click', () => {
    if (!recognition) return;
    if (!listening) {
      recognition.start();
    } else {
      recognition.stop();
    }
  });
</script>
<script>
  // === Tombol Hapus Prompt ===
  const clearBtn = document.getElementById('clearBtn');
  clearBtn.addEventListener('click', () => {
    promptInput.value = "";
    promptInput.focus();

    // animasi feedback kecil biar elegan ✨
    clearBtn.textContent = "✅ Dihapus!";
    clearBtn.style.background = "#2a9d8f";

    setTimeout(() => {
      clearBtn.textContent = "🧹 Hapus Prompt";
      clearBtn.style.background = "#6c757d";
    }, 1500);
  });
</script>



</body>
</html>
