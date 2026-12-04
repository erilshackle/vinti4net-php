<!doctype html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vinti4Net — Exemplos de Integração</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.30.0/themes/prism-tomorrow.min.css">
    <style>
        :root{color-scheme:light dark;--bg:#f8fafc;--surface:#fff;--text:#0f172a;--muted:#64748b;--border:#e2e8f0;--primary:#2563eb;--hover:#1d4ed8}
        @media(prefers-color-scheme:dark){:root{--bg:#0f172a;--surface:#1e293b;--text:#f8fafc;--muted:#94a3b8;--border:#334155;--primary:#3b82f6;--hover:#2563eb}}
        *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font:16px/1.6 Inter,system-ui,-apple-system,"Segoe UI",sans-serif}
        .container{width:min(1080px,calc(100% - 32px));min-height:100vh;margin:auto;display:grid;grid-template-columns:1.1fr .9fr;gap:64px;align-items:center;padding:56px 0}
        .eyebrow{margin:0 0 8px;color:var(--primary);font-size:.85rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
        h1{margin:0 0 16px;font-size:clamp(2rem,5vw,3.25rem);line-height:1.12}.lead{margin:0 0 32px;color:var(--muted);font-size:1.06rem}
        .steps{display:grid;gap:20px}.step{display:grid;grid-template-columns:38px 1fr;gap:14px}.step-number{width:38px;height:38px;display:grid;place-items:center;border-radius:50%;background:var(--primary);color:#fff;font-weight:700}
        .step h2{margin:0;font-size:1rem}.step p{margin:0;color:var(--muted);font-size:.93rem}:not(.code-drawer) > code, p code, .step code{padding:2px 5px;border-radius:4px;background:var(--border)}
        .card{position:relative;padding:30px;border:1px solid var(--border);border-radius:16px;background:var(--surface);box-shadow:0 20px 50px rgba(15,23,42,.08);transition:left .24s ease}.card h2{margin:0;font-size:1.4rem}.subtitle{margin:4px 0 22px;color:var(--muted);font-size:.94rem}
        .tabs{display:grid;grid-template-columns:repeat(5,1fr);gap:5px;margin-bottom:24px;padding:4px;border-radius:9px;background:var(--bg)}
        .tab{padding:9px 4px;border:0;border-radius:7px;background:transparent;color:var(--muted);font-size:.84rem;font-weight:600;cursor:pointer}.tab[aria-selected="true"]{background:var(--surface);color:var(--primary);box-shadow:0 1px 4px rgba(15,23,42,.13)}
        .panel[hidden]{display:none}.field{margin-bottom:16px}label{display:block;margin-bottom:5px;font-size:.89rem;font-weight:600}input{width:100%;padding:11px 12px;border:1px solid var(--border);border-radius:7px;background:var(--bg);color:var(--text);font:inherit}
        input:focus{outline:3px solid rgba(59,130,246,.2);border-color:var(--primary)}.submit{width:100%;padding:12px 18px;border:0;border-radius:7px;background:var(--primary);color:#fff;font:inherit;font-weight:700;cursor:pointer}.submit:hover{background:var(--hover)}
        .note{margin:16px 0 0;color:var(--muted);font-size:.81rem;text-align:center}.hint{margin:-5px 0 17px;color:var(--muted);font-size:.84rem}
        .code-trigger{position:fixed;top:50%;right:0;z-index:20;width:46px;height:46px;padding:0;border:1px solid var(--border);border-right:0;border-radius:8px 0 0 8px;background:var(--surface);color:var(--primary);font-size:1.25rem;font-weight:800;cursor:pointer;box-shadow:0 8px 24px rgba(15,23,42,.14);transform:translateY(-50%)}
        .code-trigger span{display:block;transition:transform .2s}.code-trigger[aria-expanded="true"] span{transform:rotate(180deg)}
        .code-drawer{position:fixed;z-index:30;top:0;right:0;width:min(520px,calc(100vw - 24px));height:100vh;padding:24px;border-left:1px solid var(--border);background:var(--surface);box-shadow:-20px 0 50px rgba(15,23,42,.16);transform:translateX(100%);transition:transform .24s ease;overflow:auto}.code-drawer.open{transform:translateX(0)}
        .code-backdrop{position:fixed;z-index:25;inset:0;background:rgba(15,23,42,.12);pointer-events:none;backdrop-filter:blur(2.5px);-webkit-backdrop-filter:blur(2.5px);visibility:hidden}.code-backdrop.open{visibility:visible!important;pointer-events:auto}
        body.code-drawer-open .card,body.code-drawer-open .eyebrow,body.code-drawer-open h1,body.code-drawer-open .lead,body.code-drawer-open .steps{transition:filter .24s ease,opacity .24s ease}
        .drawer-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:16px}.drawer-header h2{margin:0;font-size:1.15rem}.drawer-header p{margin:3px 0 0;color:var(--muted);font-size:.84rem}.drawer-selector{margin-bottom:16px}.drawer-selector label{margin-bottom:6px;font-size:.82rem}.drawer-selector select{width:100%;padding:9px 36px 9px 11px;border:1px solid var(--border);border-radius:7px;background:var(--bg);color:var(--text);font:inherit;font-size:.9rem}.close-code{flex:none;width:36px;height:36px;border:1px solid var(--border);border-radius:7px;background:var(--bg);color:var(--text);font-size:1.15rem;cursor:pointer}
        .code-actions{display:flex;justify-content:flex-end;margin-bottom:-1px}.copy-code{padding:7px 10px;border:1px solid var(--border);border-bottom:0;border-radius:7px 7px 0 0;background:var(--bg);color:var(--primary);font:inherit;font-size:.82rem;font-weight:700;cursor:pointer}
        pre{height:calc(100vh - 150px);min-height:240px;margin:0;padding:18px;border:1px solid var(--border);border-radius:8px 0 8px 8px;background:#0f172a;color:#e2e8f0;font:13px/1.65 "Cascadia Code","Courier New",monospace;white-space:pre;overflow-wrap:normal;overflow:auto}
        .code-drawer pre code{display:block;margin:0;padding:0;border:0;border-radius:0;background:transparent;color:inherit;font:inherit;white-space:pre;overflow-wrap:normal;text-shadow:none}
        .code-drawer pre[class*="language-"]{background:#0f172a;color:#e2e8f0}
        .code-drawer code[class*="language-"]{background:transparent;text-shadow:none}
        .code-drawer,.code-drawer pre{scrollbar-width:none;-ms-overflow-style:none}
        .code-drawer::-webkit-scrollbar,.code-drawer pre::-webkit-scrollbar{display:none;width:0;height:0}
        @media(max-width:800px){.container{grid-template-columns:1fr;gap:38px;padding:40px 0}.code-drawer{width:min(440px,calc(100vw - 16px))}}@media(max-width:440px){.card{padding:20px}.tabs{grid-template-columns:repeat(3,1fr)}}
    </style>
</head>
<body>
<main class="container">
    <section>
        <p class="eyebrow">Exemplos de integração</p>
        <h1>Pagamentos com Vinti4Net</h1>
        <p class="lead">Experimente compra, pagamento de serviço, recarga, estorno e <a href="token_example.php">tokenização Vinti4</a>.</p>
        <div class="steps">
            <article class="step"><span class="step-number">1</span><div><h2>Configure as credenciais</h2><p>Defina <code>VINTI4_POS_ID</code> e <code>VINTI4_AUTH_CODE</code>. O endpoint personalizado é opcional.</p></div></article>
            <article class="step"><span class="step-number">2</span><div><h2>Escolha uma operação</h2><p>Cada aba envia os dados ao seu próprio arquivo de preparação.</p></div></article>
            <article class="step"><span class="step-number">3</span><div><h2>Envie para a SISP</h2><p>A biblioteca cria o formulário para o endpoint da operação.</p></div></article>
            <article class="step"><span class="step-number">4</span><div><h2>Receba o resultado</h2><p>Pagamento, estorno e tokenização têm callbacks separados, que processam <code>$_POST</code>.</p></div></article>
        </div>
    </section>
    <section class="card" aria-label="Iniciar transação">
        <h2>Iniciar transação</h2>
        <p class="subtitle">Selecione a operação e preencha os dados necessários.</p>
        <div class="tabs" role="tablist" aria-label="Tipo de transação">
            <button class="tab" type="button" role="tab" id="tab-purchase" aria-controls="panel-purchase" aria-selected="true" data-operation="purchase">Compra</button>
            <button class="tab" type="button" role="tab" id="tab-service" aria-controls="panel-service" aria-selected="false" tabindex="-1" data-operation="service">Serviço</button>
            <button class="tab" type="button" role="tab" id="tab-recharge" aria-controls="panel-recharge" aria-selected="false" tabindex="-1" data-operation="recharge">Recarga</button>
            <button class="tab" type="button" role="tab" id="tab-refund" aria-controls="panel-refund" aria-selected="false" tabindex="-1" data-operation="refund">Estorno</button>
            <button class="tab" type="button" role="tab" id="tab-token" aria-controls="panel-token" aria-selected="false" tabindex="-1" data-operation="token">Token</button>
        </div>
        <div class="panel" role="tabpanel" id="panel-purchase" aria-labelledby="tab-purchase">
            <form action="purchase_example.php" method="post">
                <div class="field"><label for="purchase-amount">Valor (CVE)</label><input id="purchase-amount" name="amount" type="number" min="1" step="1" value="1000" required></div>
                <div class="field"><label for="purchase-email">Email do cliente</label><input id="purchase-email" name="email" type="email" value="cliente@example.cv" required></div>
                <button class="submit" type="submit">Iniciar compra</button>
            </form>
        </div>
        <div class="panel" role="tabpanel" id="panel-service" aria-labelledby="tab-service" hidden>
            <form action="service_example.php" method="post">
                <div class="field"><label for="service-amount">Valor (CVE)</label><input id="service-amount" name="amount" type="number" min="1" step="1" value="1000" required></div>
                <div class="field"><label for="service-entity">Entidade</label><input id="service-entity" name="entity" inputmode="numeric" pattern="[0-9]+" required></div>
                <div class="field"><label for="service-number">Referência</label><input id="service-number" name="number" inputmode="numeric" pattern="[0-9]{1,9}" required></div>
                <button class="submit" type="submit">Pagar serviço</button>
            </form>
        </div>
        <div class="panel" role="tabpanel" id="panel-recharge" aria-labelledby="tab-recharge" hidden>
            <form action="recharge_example.php" method="post">
                <div class="field"><label for="recharge-amount">Valor (CVE)</label><input id="recharge-amount" name="amount" type="number" min="1" step="1" value="500" required></div>
                <div class="field"><label for="recharge-entity">Entidade</label><input id="recharge-entity" name="entity" inputmode="numeric" pattern="[0-9]+" required></div>
                <div class="field"><label for="recharge-number">Telemóvel/referência</label><input id="recharge-number" name="number" inputmode="numeric" pattern="[0-9]{1,9}" required></div>
                <button class="submit" type="submit">Iniciar recarga</button>
            </form>
        </div>
        <div class="panel" role="tabpanel" id="panel-token" aria-labelledby="tab-token" hidden>
            <p>Crie, utilize ou cancele tokens no fluxo completo da SISP.</p>
            <a class="submit" href="token_example.php" style="display:block;text-decoration:none;text-align:center">Abrir exemplos de token</a>
        </div>
        <div class="panel" role="tabpanel" id="panel-refund" aria-labelledby="tab-refund" hidden>
            <form action="refund_example.php" method="post">
                <div class="field"><label for="refund-amount">Valor integral da compra (CVE)</label><input id="refund-amount" name="amount" type="number" min="1" step="1" required></div>
                <div class="field"><label for="refund-period">Clearing Period original</label><input id="refund-period" name="clearing_period" inputmode="numeric" required></div>
                <div class="field"><label for="refund-transaction">Transaction ID original</label><input id="refund-transaction" name="transaction_id" required></div>
                <p class="hint">Use os três valores da mesma compra aprovada e ainda não estornada.</p>
                <button class="submit" type="submit">Solicitar estorno</button>
            </form>
        </div>
        <p class="note">As credenciais são lidas das variáveis de ambiente.</p>
        <p class="note"><a href="token_example.php">Criar token, pagar com token ou cancelar token</a></p>
    </section>
</main>
<div class="code-backdrop" id="code-backdrop" aria-hidden="true"></div>
<button class="code-trigger" id="code-trigger" type="button" aria-controls="code-drawer" aria-expanded="false" aria-label="Abrir código do exemplo"><span aria-hidden="true">‹</span></button>
<aside class="code-drawer" id="code-drawer" aria-labelledby="code-title" aria-hidden="true">
    <div class="drawer-header">
        <div><h2 id="code-title">Código da compra</h2><p id="code-file">purchase_example.php</p></div>
        <button class="close-code" id="close-code" type="button" aria-label="Fechar painel">×</button>
    </div>
    <div class="drawer-selector">
        <label for="code-example-select">Exemplo de código</label>
        <select id="code-example-select">
            <option value="purchase">Compra</option>
            <option value="service">Serviço</option>
            <option value="recharge">Recarga</option>
            <option value="refund">Estorno</option>
            <option value="token">Token</option>
        </select>
    </div>
    <div class="code-actions"><button class="copy-code" id="copy-code" type="button">Copiar código</button></div>
    <pre><code id="code-content" class="language-php"></code></pre>
</aside>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.30.0/components/prism-core.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.30.0/components/prism-markup.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.30.0/components/prism-markup-templating.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.30.0/components/prism-clike.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.30.0/components/prism-php.min.js"></script>
<script>
    const tabs=[...document.querySelectorAll('[role="tab"]')];
    const drawer=document.getElementById('code-drawer');
    const backdrop=document.getElementById('code-backdrop');
    const trigger=document.getElementById('code-trigger');
    const codeTitle=document.getElementById('code-title');
    const codeFile=document.getElementById('code-file');
    const codeContent=document.getElementById('code-content');
    const copyCode=document.getElementById('copy-code');
    const codeExampleSelect=document.getElementById('code-example-select');

    const examples={
        purchase:{title:'Código da compra',file:'purchase_example.php',code:`$vinti4 = new Vinti4Net($posId, $authCode, $endpoint);
$amount = (string) ($_POST['amount'] ?? '');
$email = trim((string) ($_POST['email'] ?? ''));

$billing = Billing::from([
    'email' => $email,
    'country' => '132',
    'city' => 'Praia',
    'address' => 'Avenida Cidade de Lisboa',
    'postalCode' => '7600',
]);

$vinti4->preparePurchase($amount, $billing);
$vinti4->setMerchant(Vinti4Net::generateMerchantRef());
echo $vinti4->createPaymentForm($callbackUrl, 'pt');`},
        service:{title:'Código do serviço',file:'service_example.php',code:`$vinti4 = new Vinti4Net($posId, $authCode, $endpoint);

$vinti4->prepareServicePayment(
    (string) ($_POST['amount'] ?? ''),
    (int) ($_POST['entity'] ?? ''),
    (string) ($_POST['number'] ?? '')
);
$vinti4->setMerchant(Vinti4Net::generateMerchantRef());
echo $vinti4->createPaymentForm($callbackUrl, 'pt');`},
        recharge:{title:'Código da recarga',file:'recharge_example.php',code:`$vinti4 = new Vinti4Net($posId, $authCode, $endpoint);

$vinti4->prepareRecharge(
    (string) ($_POST['amount'] ?? ''),
    (int) ($_POST['entity'] ?? ''),
    (string) ($_POST['number'] ?? '')
);
$vinti4->setMerchant(Vinti4Net::generateMerchantRef());
echo $vinti4->createPaymentForm($callbackUrl, 'pt');`},
        refund:{title:'Código do estorno',file:'refund_example.php',code:`$vinti4 = new Vinti4Net($posId, $authCode, $endpoint);

$vinti4->prepareRefund(
    amount: (string) ($_POST['amount'] ?? ''),
    transactionID: (string) ($_POST['transaction_id'] ?? ''),
    clearingPeriod: (string) ($_POST['clearing_period'] ?? '')
);
$vinti4->setMerchant(Vinti4Net::generateMerchantRef());
echo $vinti4->createPaymentForm($callbackUrl, 'pt');`},
        token:{title:'Código da tokenização',file:'token_example.php',code:`match ($code) {
    '5' => $client->prepareTokenRequest($amount),
    '6' => $client->prepareTokenPurchase($token, $amount),
    '2' => $client->prepareTokenServicePayment(
        $token, $amount, (int) $entity, $number
    ),
    '3' => $client->prepareTokenRecharge(
        $token, $amount, (int) $entity, $number
    ),
    '7' => $client->prepareTokenCancellation($token),
    default => throw new Vinti4Exception('Operação desconhecida.'),
};

$form = $client->createPaymentForm($callback);`}
    };

    function setCode(operation){const example=examples[operation]||examples.purchase;codeTitle.textContent=example.title;codeFile.textContent=example.file;codeContent.textContent=example.code;if(window.Prism)window.Prism.highlightElement(codeContent)}
    function setDrawer(open){drawer.classList.toggle('open',open);backdrop.classList.toggle('open',open);backdrop.style.pointerEvents=open?'auto':'none';backdrop.setAttribute('aria-hidden',String(!open));drawer.setAttribute('aria-hidden',String(!open));trigger.setAttribute('aria-expanded',String(open))}
    function activate(tab){tabs.forEach(item=>{const active=item===tab;item.setAttribute('aria-selected',String(active));item.tabIndex=active?0:-1;document.getElementById(item.getAttribute('aria-controls')).hidden=!active});setCode(tab.dataset.operation);codeExampleSelect.value=tab.dataset.operation}

    trigger.addEventListener('click',()=>setDrawer(!drawer.classList.contains('open')));
    document.getElementById('close-code').addEventListener('click',()=>setDrawer(false));
    backdrop.addEventListener('click',()=>setDrawer(false));
    codeExampleSelect.addEventListener('change',()=>{const operation=codeExampleSelect.value;const tab=document.querySelector(`[data-operation="${operation}"]`);if(tab)activate(tab)});
    copyCode.addEventListener('click',async()=>{await navigator.clipboard.writeText(codeContent.textContent);copyCode.textContent='Copiado';setTimeout(()=>copyCode.textContent='Copiar código',1400)});
    document.addEventListener('keydown',event=>{if(event.key==='Escape')setDrawer(false)});
    tabs.forEach((tab,index)=>{tab.addEventListener('click',()=>activate(tab));tab.addEventListener('keydown',event=>{const delta=event.key==='ArrowRight'?1:event.key==='ArrowLeft'?-1:0;if(!delta)return;event.preventDefault();const next=tabs[(index+delta+tabs.length)%tabs.length];activate(next);next.focus()})});
    setCode('purchase');codeExampleSelect.value='purchase';
</script>
</body>
</html>
