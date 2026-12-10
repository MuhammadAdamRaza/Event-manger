<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Check-In Scanner</title>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #0f172a; color: #f8fafc; margin: 0; padding: 16px; }
        .container { max-width: 480px; margin: 0 auto; }
        h1 { font-size: 1.25rem; margin-bottom: 12px; text-align: center; }
        .card { background: #1e293b; border-radius: 12px; padding: 16px; margin-bottom: 16px; }
        label { display: block; font-size: 0.85rem; color: #94a3b8; margin-bottom: 6px; }
        input { width: 100%; box-sizing: border-box; padding: 10px; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: #f8fafc; margin-bottom: 10px; }
        button { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #4f46e5; color: white; font-weight: 600; cursor: pointer; }
        #reader { width: 100%; border-radius: 8px; overflow: hidden; }
        .status { padding: 12px; border-radius: 8px; margin-top: 12px; font-weight: 600; display: none; }
        .status.ok { display: block; background: #065f46; color: #d1fae5; }
        .status.err { display: block; background: #7f1d1d; color: #fee2e2; }
    </style>
</head>
<body>
<div class="container">
    <h1>Staff QR Check-In Scanner</h1>

    <div class="card">
        <label for="apiToken">Staff Sanctum Bearer Token</label>
        <input id="apiToken" type="password" placeholder="Paste staff API token...">
    </div>

    <div class="card">
        <div id="reader"></div>
        <div id="status" class="status"></div>
    </div>

    <div class="card">
        <label for="manualToken">Or Enter Ticket UUID Manually</label>
        <input id="manualToken" type="text" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">
        <button onclick="submitCheckIn(document.getElementById('manualToken').value)">Check In</button>
    </div>
</div>

<script>
    let isProcessing = false;

    async function submitCheckIn(token) {
        const bearer = document.getElementById('apiToken').value.trim();
        const statusEl = document.getElementById('status');

        if (!bearer) {
            statusEl.className = 'status err';
            statusEl.textContent = 'Please enter your Staff API token first.';
            return;
        }
        if (!token || isProcessing) return;
        isProcessing = true;

        try {
            const res = await fetch('/api/check-in', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + bearer,
                },
                body: JSON.stringify({ token: token.trim() }),
            });

            const data = await res.json();
            if (res.ok) {
                statusEl.className = 'status ok';
                statusEl.textContent = `Checked in: ${data.ticket.user.name} (${data.ticket.ticket_type.name})`;
            } else {
                statusEl.className = 'status err';
                statusEl.textContent = data.message || 'Check-in failed.';
            }
        } catch (e) {
            statusEl.className = 'status err';
            statusEl.textContent = 'Network error during check-in.';
        } finally {
            setTimeout(() => { isProcessing = false; }, 1500);
        }
    }

    const scanner = new Html5QrcodeScanner('reader', { fps: 10, qrbox: { width: 240, height: 240 } });
    scanner.render((decodedText) => submitCheckIn(decodedText));
</script>
</body>
</html>
