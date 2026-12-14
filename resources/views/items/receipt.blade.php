<article id="receipt-view" aria-label="Comprovante de entrega">
    <header class="receipt-brand">
        <img
            class="receipt-brand-logo"
            src="{{ asset('vendor/laravel-usp-theme/skins/fflch/images/logo_fflch.png') }}"
            alt="FFLCH"
        >
        <div class="receipt-brand-copy">
            <div class="receipt-brand-unit">Faculdade de Filosofia, Letras e Ciências Humanas</div>
            <div class="receipt-brand-name">Achados e Perdidos</div>
        </div>
    </header>

    <h1 class="receipt-title">Recibo de Entrega</h1>

    <section class="receipt-item">
        <div class="receipt-label">Item devolvido</div>
        <div class="receipt-item-name" id="print-item-name"></div>
    </section>

    <section class="receipt-details" aria-label="Dados da entrega">
        <div class="receipt-row">
            <span class="receipt-label">Data achado:</span>
            <span class="receipt-value" id="print-item-found"></span>
        </div>
        <div class="receipt-row">
            <span class="receipt-label">Data entrega:</span>
            <span class="receipt-value" id="print-delivery-date"></span>
        </div>
        <div class="receipt-row receipt-row-recipient">
            <span class="receipt-label">Entregue a:</span>
            <span class="receipt-value" id="print-receiver-name"></span>
        </div>
        <div class="receipt-row">
            <span class="receipt-label">Documento:</span>
            <span class="receipt-value" id="print-receiver-doc"></span>
        </div>
    </section>

    <footer class="receipt-footer">
        <div class="receipt-signature-line"></div>
        <div class="receipt-signature-label">Assinatura do Receptor</div>
        <div class="receipt-thanks">FFLCH - USP - Obrigado!</div>
        <div class="receipt-printed-at">Impresso em <span id="print-date"></span></div>
    </footer>
</article>

<script>
function formatReceiptDate(value, includeTime = false) {
    if (!value) return '—';

    const date = /^\d{4}-\d{2}-\d{2}$/.test(value)
        ? new Date(`${value}T00:00:00`)
        : new Date(value);

    if (Number.isNaN(date.getTime())) return value;

    return new Intl.DateTimeFormat('pt-BR', includeTime
        ? { dateStyle: 'short', timeStyle: 'medium' }
        : { dateStyle: 'short' }
    ).format(date);
}

function printDeliveryReceipt(itemId, itemName, itemFoundAt, receiverName, receiverDoc, deliveredAt = null) {
    document.getElementById('print-date').textContent = formatReceiptDate(new Date().toISOString(), true);
    document.getElementById('print-item-name').textContent = itemName || '—';
    document.getElementById('print-item-found').textContent = formatReceiptDate(itemFoundAt);
    document.getElementById('print-receiver-name').textContent = receiverName || '—';
    document.getElementById('print-receiver-doc').textContent = receiverDoc || '—';
    document.getElementById('print-delivery-date').textContent = formatReceiptDate(deliveredAt, true);

    window.print();
}

@if(session('printReceipt'))
    document.addEventListener('DOMContentLoaded', function() {
        const receipt = @json(session('printReceipt'));
        printDeliveryReceipt(
            receipt.id,
            receipt.name,
            receipt.found_at,
            receipt.receiver_name,
            receipt.receiver_doc,
            receipt.delivered_at
        );
    });
@endif
</script>
