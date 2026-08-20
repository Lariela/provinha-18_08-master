<?php
session_start();

if (!isset($_SESSION['temp_usuario_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure NFC | Verificação</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="nfc-page">
    <a href="index.php" class="back-button">← <span>Voltar</span></a>

    <main class="nfc-card">
        <div class="nfc-ring"><div class="nfc-symbol">⌁</div></div>
        <span class="eyebrow">ETAPA 02 DE 02</span>
        <h1>Confirme sua identidade</h1>
        <p>Aproxime sua tag NFC do celular para concluir o acesso com segurança.</p>

        <button id="lerNfc" class="primary-button">Ler minha tag NFC <span>→</span></button>
        <div id="status" class="status" aria-live="polite">Pronto para iniciar a leitura.</div>
    </main>

<script>
const btnLer = document.getElementById('lerNfc');
const statusEl = document.getElementById('status');

function setStatus(text, type = '') {
    statusEl.textContent = text;
    statusEl.className = 'status ' + type;
}

btnLer.addEventListener('click', async () => {
    if (!window.isSecureContext) {
        setStatus('A leitura NFC precisa de uma conexão segura (HTTPS).', 'error');
        return;
    }

    if (!('NDEFReader' in window)) {
        setStatus('A leitura NFC não está disponível neste ambiente. Abra no Google Chrome do Android, com NFC ativado, usando HTTPS.', 'error');
        return;
    }

    try {
        btnLer.disabled = true;
        btnLer.innerHTML = 'Aguardando tag... <span>⌁</span>';
        setStatus('Aproxime a tag NFC do aparelho.', 'loading');

        const ndef = new NDEFReader();
        await ndef.scan();

        ndef.onreading = async event => {
            let nfcSerial = event.serialNumber || '';

            if (!nfcSerial && event.message) {
                const decoder = new TextDecoder();
                for (const record of event.message.records) {
                    if (record.recordType === 'text') {
                        nfcSerial = decoder.decode(record.data).trim();
                        break;
                    }
                }
            }

            if (!nfcSerial) {
                setStatus('Não foi possível identificar a tag.', 'error');
                btnLer.disabled = false;
                btnLer.innerHTML = 'Tentar novamente <span>→</span>';
                return;
            }

            setStatus('Tag identificada. Validando...', 'loading');
            await enviarParaBackend(nfcSerial);
        };
    } catch (error) {
        console.error(error);
        setStatus('Não foi possível iniciar a leitura NFC.', 'error');
        btnLer.disabled = false;
        btnLer.innerHTML = 'Tentar novamente <span>→</span>';
    }
});

async function enviarParaBackend(serial) {
    try {
        const response = await fetch('processar_nfc.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ nfc_hash: serial })
        });

        const data = await response.json();

        if (data.sucesso) {
            setStatus('Autenticação concluída. Entrando...', 'success');
            setTimeout(() => window.location.href = 'painel.php', 500);
        } else {
            setStatus(data.erro || 'Tag NFC não autorizada.', 'error');
            btnLer.disabled = false;
            btnLer.innerHTML = 'Tentar novamente <span>→</span>';
        }
    } catch (error) {
        console.error(error);
        setStatus('Erro ao comunicar com o servidor.', 'error');
        btnLer.disabled = false;
        btnLer.innerHTML = 'Tentar novamente <span>→</span>';
    }
}
</script>
</body>
</html>
