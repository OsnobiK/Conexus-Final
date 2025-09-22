@extends('layouts.app')

@section('title', 'Sala Ao Vivo - ' . $tituloTema)

@push('styles')
<style>
    /* --- VARIÁVEIS DE COR --- */
    :root {
        --conexus-primary: #6c57d4;
        --conexus-secondary: #14afa0;
        --conexus-dark: #1a1a2e;
        --conexus-light-bg: #21213e;
        --conexus-text-dark: #333;
        --conexus-text-light: #ffffff;
        --conexus-danger: #e74c3c;
    }

    /* --- LAYOUT DE PÁGINA --- */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    /* Remove o overflow:hidden para permitir a rolagem quando necessário */
    html,
    body {
        height: 100%;
    }

    body {
        font-family: 'Poppins', Arial, sans-serif;
        background-color: var(--conexus-dark);
        color: var(--conexus-text-light);
    }

    #app,
    #app>main {
        height: 100%;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .chat-container {
        display: flex;
        flex-direction: column;
        width: 100%;
        min-height: 100%;
        /* Garante que o container tente ocupar a tela toda */
        background: var(--conexus-dark);
        padding: 25px;
    }

    .header {
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .subheader {
        text-align: center;
        font-size: 16px;
        opacity: 0.8;
        margin-bottom: 25px;
    }

    .chat-room {
        display: grid;
        grid-template-columns: 1fr 420px;
        /* Coluna do vídeo flexível, coluna do chat fixa e um pouco maior */
        gap: 15px;
        flex: 1;
        min-height: 0;
    }

    .left-panel {
        display: grid;
        grid-template-rows: 1fr auto;
        gap: 20px;
        min-height: 0;
    }

    /* CORREÇÃO: Aumenta a altura mínima da área de vídeo */
    .video-area {
        
        height: 700px;
       
        /* Força a área de vídeo a ser maior */
    }

   .participants-area{
    height: 400px;
   }
    
    
    .video-area,
    .participants-area,
    .chatbox-area {
        background: var(--conexus-light-bg);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        flex-direction: column;
         
         min-height: 0;
    }

    .video-stack {
        position: relative;
        flex-grow: 1;
        background-color: #000;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        width: 100%;
    }

    .video-box {
        border-radius: 8px;
        overflow: hidden;
        background: #000;
        position: absolute;
    }

    .video-box.doctor {
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    video,
    .avatar {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        
    }

    .avatar {
        background: #0f0f0f;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        font-weight: 700;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.5s ease-in-out;
    }

    .avatar img {
       border-radius: 50%;
        
    }

    .video-box.user {
        bottom: 15px;
        right: 15px;
        width: 25%;
        max-width: 220px;
        aspect-ratio: 4/3;
        z-index: 10;
        border: 3px solid rgba(255, 255, 255, 0.4);
    }

    .video-box.user .avatar {
        position: relative;
        transform: none;
        top: auto;
        left: auto;
        opacity: 1;
        width: 100%;
        height: 100%;
        border-radius: 0;
        font-size: 3rem;
    }

    .action-bar {
        background: rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(5px);
        padding: 10px 20px;
        border-radius: 50px;
        display: flex;
        gap: 15px;
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 15;
    }

    .action-bar button {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        background-color: rgba(255, 255, 255, 0.2);
        transition: background-color 0.2s;
    }

    .action-bar button:hover {
        background-color: rgba(255, 255, 255, 0.4);
    }

    .action-bar button.hangup {
        background-color: var(--conexus-danger);
    }

    .action-bar button.hangup:hover {
        background-color: #c0392b;
    }

    .panel-title {
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        flex-shrink: 0;
    }

    .participants-list {
        flex-grow: 1;
        overflow-y: auto;
        padding-right: 5px;
    }

    .participant {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .p-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: white;
        flex-shrink: 0;
        overflow: hidden;
    }

    .p-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .p-name {
        font-weight: 600;
    }

    .p-role {
        font-size: 0.8rem;
        opacity: 0.7;
    }

    .messages-list {
        flex-grow: 1;
        overflow-y: auto;
        padding-right: 10px;
        margin-bottom: 15px;
    }

    .message {
        margin-bottom: 12px;
    }

    .message .author {
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--conexus-secondary);
        margin-bottom: 3px;
    }

    .message .text {
        background: #2c2c4a;
        padding: 8px 12px;
        border-radius: 0 8px 8px 8px;
        font-size: 0.95rem;
        line-height: 1.4;
        word-wrap: break-word;
    }

    .message.sent {
        text-align: right;
    }

    .message.sent .text {
        background-color: var(--conexus-primary);
        border-radius: 8px 0 8px 8px;
    }

    .chat-input-form {
        display: flex;
        gap: 10px;
        flex-shrink: 0;
    }

    .chat-input-form input {
        flex-grow: 1;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: #2c2c4a;
        border-radius: 8px;
        padding: 10px 15px;
        color: var(--conexus-text-light);
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
    }

    .chat-input-form input:focus {
        outline: none;
        border-color: var(--conexus-primary);
    }

    .chat-input-form button {
        border: none;
        background: var(--conexus-primary);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.2s;
    }

    .chat-input-form button:hover {
        background: #5846b8;
    }

    /* --- RESPONSIVIDADE --- */
    @media (max-width: 1100px) {
        .chat-room {
            grid-template-columns: 1fr;
            /* Coluna única para empilhar */
        }
    }
</style>
@endpush

@section('content')
<div class="chat-container">
    <div class="header">Salas Ao Vivo - Conexus</div>
    <div class="subheader">Tema: <strong>{{ $tituloTema }}</strong></div>

    <div class="chat-room">
        <div class="left-panel">
            <div class="video-area">
                <div class="video-stack">
                    <div class="video-box doctor">
                        <video id="doctorVideo" preload="auto" autoplay muted playsinline>
                            <source src="{{ asset('src/Ansiedade.mp4') }}" type="video/mp4">
                        </video>
                        <div class="avatar" id="doctorAvatar">
                            @if($criador->profile_image)
                            <img src="{{ asset('storage/' . $criador->profile_image) }}" alt="Foto do Doutor">
                            @else
                            {{ strtoupper(substr($criador->name, 0, 1)) }}
                            @endif
                        </div>
                    </div>
                    <div class="video-box user">
                        <div class="avatar" id="userAvatar">
                            @if($userProfileImage)
                            <img src="{{ asset('storage/' . $userProfileImage) }}" alt="Sua foto">
                            @else
                            {{ strtoupper(substr($userName, 0, 1)) }}
                            @endif
                        </div>
                    </div>
                </div>

                <div class="action-bar">
                    <button title="Mutar/Desmutar" id="toggleMicBtn"><i class="bi bi-mic-fill"></i></button>
                    <button title="Ligar/Desligar Câmera" id="toggleCamBtn"><i class="bi bi-camera-video-fill"></i></button>
                    <button title="Sair da Chamada" class="hangup" id="hangUpBtn"><i class="bi bi-telephone-fill"></i></button>
                </div>
            </div>
            <div class="participants-area">
                <div class="panel-title">Participantes</div>
                <div class="participants-list" id="participants-list">
                    {{-- Populado via JS --}}
                </div>
            </div>
        </div>

        <div class="chatbox-area">
            <div class="panel-title">Chat da Sala</div>
            <div class="messages-list" id="messages-list">
                {{-- Populado via JS --}}
            </div>
            <form class="chat-input-form" id="chat-form">
                <input type="text" id="message-input" placeholder="Digite sua mensagem..." autocomplete="off">
                <button type="submit">Enviar</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- VARIÁVEIS DO LARAVEL ---
        const temaAtual = @json($tema);
        const userName = @json($userName);
        const userProfileImage = @json($userProfileImage);
        const criadorName = @json($criador -> name);
        const criadorProfileImage = @json($criador -> profile_image);
        const tituloTema = @json($tituloTema);

        // --- SELETORES DE ELEMENTOS ---
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');
        const messagesList = document.getElementById('messages-list');
        const participantsList = document.getElementById('participants-list');
        const doctorVideo = document.getElementById('doctorVideo');
        const doctorAvatar = document.getElementById('doctorAvatar');
        const toggleMicBtn = document.getElementById('toggleMicBtn');
        const toggleCamBtn = document.getElementById('toggleCamBtn');
        const hangUpBtn = document.getElementById('hangUpBtn');

        // --- LÓGICA DOS CONTROLES DE VÍDEO ---
        hangUpBtn.addEventListener('click', () => {
            window.location.href = "{{ route('salas.agendadas') }}";
        });
        toggleMicBtn.addEventListener('click', () => {
            doctorVideo.muted = !doctorVideo.muted;
            toggleMicBtn.innerHTML = doctorVideo.muted ? '<i class="bi bi-mic-mute-fill"></i>' : '<i class="bi bi-mic-fill"></i>';
        });
        toggleCamBtn.addEventListener('click', () => {
            const isCamOn = doctorVideo.style.opacity !== '0';
            doctorVideo.style.opacity = isCamOn ? '0' : '1';
            toggleCamBtn.innerHTML = isCamOn ? '<i class="bi bi-camera-video-off-fill"></i>' : '<i class="bi bi-camera-video-fill"></i>';
        });

        function switchToDoctorAvatar() {
            doctorVideo.style.opacity = '0';
            doctorAvatar.style.opacity = '1';
            doctorVideo.style.pointerEvents = 'none';
            iniciarCiclos();
        }

        doctorVideo.addEventListener('ended', switchToDoctorAvatar);
        doctorVideo.play().catch(() => {
            console.warn("Autoplay do vídeo foi bloqueado.");
            switchToDoctorAvatar();
        });

        // --- LÓGICA DO CHAT E PARTICIPANTES ---
        const participantes = [{
                nome: criadorName,
                corBg: "#6c5ce7",
                corTxt: "#ffffff",
                bot: true,
                rotulo: "Moderador",
                imagem: criadorProfileImage ? `{{ asset('storage') }}/${criadorProfileImage}` : null
            },
            {
                nome: userName,
                corBg: "#14afa0",
                corTxt: "#ffffff",
                bot: false,
                rotulo: "Você",
                imagem: userProfileImage ? `{{ asset('storage') }}/${userProfileImage}` : null
            },
            {
                nome: "Zatch Bell",
                corBg: "#2b2aff",
                corTxt: "#ffffff",
                bot: true,
                rotulo: "Participante",
                imagem: 'data:image/jpeg;base64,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'
            },
            {
                nome: "Powder",
                corBg: "#a42bff",
                corTxt: "#ffffff",
                bot: true,
                rotulo: "Participante",
                imagem: 'https://i.pinimg.com/474x/ee/fe/2b/eefe2be9ad106a6a8157324fc9802a34.jpg'
            },
            {
                nome: "Zeno Bell",
                corBg: "#5b2bff",
                corTxt: "#ffffff",
                bot: true,
                rotulo: "Participante",
                imagem: 'data:image/jpeg;base64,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'
            }
        ];

        function inicial(nome) {
            return nome.trim().charAt(0).toUpperCase();
        }

        function renderParticipants() {
            participantsList.innerHTML = '';
            participantes.forEach(p => {
                const pDiv = document.createElement('div');
                pDiv.className = 'participant';

                let avatarHTML = '';
                if (p.imagem) {
                    avatarHTML = `<img src="${p.imagem}" alt="${p.nome}">`;
                } else {
                    avatarHTML = inicial(p.nome);
                }

                pDiv.innerHTML = `
                    <div class="p-avatar" style="background-color: ${p.corBg}; color: ${p.corTxt}">${avatarHTML}</div>
                    <div>
                        <div class="p-name">${p.nome}</div>
                        <div class="p-role">${p.rotulo}</div>
                    </div>
                `;
                participantsList.appendChild(pDiv);
            });
        }

        function addMessage(text, author, isSent) {
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message');
            if (isSent) messageDiv.classList.add('sent');

            const authorColor = participantes.find(p => p.nome === author)?.corBg || '#6b7280';

            messageDiv.innerHTML = `
                <div class="author" style="color: ${authorColor}">${author}</div>
                <div class="text">${text}</div>
            `;
            messagesList.appendChild(messageDiv);
            messagesList.scrollTop = messagesList.scrollHeight;
        }

        chatForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const messageText = messageInput.value.trim();
            if (messageText !== '') {
                addMessage(messageText, userName, true);
                messageInput.value = '';
                messageInput.focus();
            }
        });

        // --- LÓGICA DA SIMULAÇÃO DE CHAT ---
        const falasModerador = {
            ansiedade: ["Como a ansiedade afeta vocês no dia a dia?", "Quais técnicas de respiração ajudam nos picos de ansiedade?"],
            depressao: ["O que tem ajudado nos dias mais difíceis?", "Como o apoio de amigos tem impactado vocês?"]
        };
        const falasBots = {
            ansiedade: ["Exercícios de respiração me ajudam a centrar.", "Evitar cafeína à noite melhorou meu sono."],
            depressao: ["Pequenas caminhadas ao sol fazem diferença no meu humor.", "Conversar com alguém de confiança alivia o peso."]
        };

        function falaModerador() {
            const lista = falasModerador[temaAtual] || falasModerador.ansiedade;
            return lista[Math.floor(Math.random() * lista.length)];
        }

        function falaBot() {
            const lista = falasBots[temaAtual] || falasBots.ansiedade;
            return lista[Math.floor(Math.random() * lista.length)];
        }

        function iniciarRodada() {
            addMessage(falaModerador(), criadorName, false);
            const bots = participantes.filter(p => p.bot && p.nome !== criadorName);
            let delay = 1200;
            bots.forEach(bot => {
                delay += 4000 + Math.floor(Math.random() * 3000);
                setTimeout(() => addMessage(falaBot(), bot.nome, false), delay);
            });
        }

        function iniciarCiclos() {
            setTimeout(() => {
                iniciarRodada();
                setInterval(iniciarRodada, 35000); // Aumentei o tempo para conversas mais espaçadas
            }, 2000);
        }

        // --- INICIALIZAÇÃO DA SALA ---
        renderParticipants();
        addMessage(`Olá, ${userName}! Bem-vindo à discussão sobre ${tituloTema}. Sinta-se à vontade para compartilhar.`, criadorName, false);
    });
</script>
@endpush