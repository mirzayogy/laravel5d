@php
    $isStaff = \App\Support\Access::managePayment($payment);
    $isOwn = auth()->check() && auth()->id() === $payment->booking->tenant_id;
    $canProof = in_array($payment->status, ['unpaid', 'overdue'], true) && $payment->type !== 'refund' && ($isStaff || $isOwn);
    $canVerify = $isStaff && $payment->status === 'waiting_verification';
    $canPay = $isStaff && $payment->status !== 'paid';
@endphp

@if ($canProof || $canVerify || $canPay)
    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title">Tindakan</h3></div>
        <div class="card-body">
            @if ($canProof)
                <form action="{{ route('payments.proof', $payment) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                    @csrf
                    <div class="form-group">
                        <label>Metode</label><br>
                        @include('partials.radio', ['name' => 'method', 'options' => ['transfer' => 'Transfer Bank', 'qris' => 'QRIS'], 'current' => 'transfer'])
                    </div>
                    <div class="form-group">
                        <label for="proof">Bukti bayar (JPG, PNG, atau PDF, maks. 4 MB)</label>
                        <input type="file" name="proof" id="proof" class="form-control-file" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <button class="btn btn-primary btn-block"><i class="fas fa-upload"></i> Kirim Bukti Bayar</button>
                </form>
            @endif

            @if ($canVerify)
                <form action="{{ route('payments.verify', $payment) }}" method="POST" class="mb-3">
                    @csrf
                    <button class="btn btn-success btn-block"><i class="fas fa-check"></i> Verifikasi (Lunas)</button>
                </form>

                <form action="{{ route('payments.reject', $payment) }}" method="POST" class="mb-3">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="notes" maxlength="255" class="form-control form-control-sm" placeholder="Alasan penolakan (opsional)">
                    </div>
                    <button class="btn btn-outline-danger btn-block"><i class="fas fa-times"></i> Tolak Bukti</button>
                </form>
            @endif

            @if ($canPay)
                <form action="{{ route('payments.pay', $payment) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="pay_method">Catat pembayaran langsung</label>
                        <select name="method" id="pay_method" class="form-control form-control-sm">
                            @foreach (\App\Support\Label::options('payment_method') as $value => $text)
                                <option value="{{ $value }}">{{ $text }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-outline-success btn-block"><i class="fas fa-money-bill"></i> Catat Lunas</button>
                </form>
            @endif
        </div>
    </div>
@endif
