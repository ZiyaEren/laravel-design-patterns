@extends('layouts.app')

@section('title', 'Karşılaştırmalı Kod Analizi')

@section('content')
    <div class="card">
        <h2>Karşılaştırmalı Kod Analizi: Ödeme Yöntemlerinin Yönetimi</h2>
        <p class="muted" style="margin-top: 0;">
            Aynı ödeme problemi hem tasarım deseni kullanılmadan (<code>if / elseif</code> zinciri) hem de
            <strong>Strategy Pattern</strong> kullanılarak çözülmüştür. Aşağıdaki form ile her iki yaklaşımı canlı olarak test edebilirsiniz.
        </p>

        <form action="{{ route('comparison.index') }}" method="GET">
            <div class="form-grid">
                <div>
                    <label for="method">Ödeme Yöntemi</label>
                    <select id="method" name="method">
                        <option value="credit_card" {{ $method === 'credit_card' ? 'selected' : '' }}>Kredi Kartı</option>
                        <option value="bank_transfer" {{ $method === 'bank_transfer' ? 'selected' : '' }}>Havale / EFT</option>
                        <option value="digital_wallet" {{ $method === 'digital_wallet' ? 'selected' : '' }}>Dijital Cüzdan</option>
                    </select>
                </div>
                <div>
                    <label for="amount">Tutar (TL)</label>
                    <input type="number" step="0.01" min="1" id="amount" name="amount" value="{{ $amount }}">
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <button type="submit" style="width: 100%;">İki Çözümü Karşılaştır</button>
                </div>
            </div>
        </form>
    </div>

    <div class="grid-2">
        <div class="card">
            <h2>1. Desensiz Çözüm (<span class="badge badge-amber">if / elseif</span>)</h2>
            <p><strong>Çalışma Çıktısı:</strong><br>{{ $withoutPatternResult }}</p>
            <p class="muted" style="margin-bottom: 4px;"><code>WithoutPatternPaymentService.php</code></p>
            <pre>if ($method === 'credit_card') {
    $commission = round($amount * 0.02, 2);
    return "Kredi Kartı ile ödendi...";
} elseif ($method === 'bank_transfer') {
    return "Havale / EFT ile ödendi...";
} elseif ($method === 'digital_wallet') {
    return "Dijital Cüzdan ile ödendi...";
}</pre>
        </div>

        <div class="card">
            <h2>2. Strategy Pattern Çözümü (<span class="badge badge-green">OOP / SOLID</span>)</h2>
            <p><strong>Çalışma Çıktısı:</strong><br>{{ $strategyResult }}</p>
            <p class="muted" style="margin-bottom: 4px;"><code>PaymentContext.php</code> + <code>PaymentStrategyInterface</code></p>
            <pre>interface PaymentStrategyInterface {
    public function pay(float $amount): string;
}

class PaymentContext {
    public function __construct(
        private PaymentStrategyInterface $strategy
    ) {}
    public function executePayment(float $amount): string {
        return $this->strategy->pay($amount);
    }
}</pre>
        </div>
    </div>

    <div class="card">
        <h2>Mimari Karşılaştırma Özeti</h2>
        <table>
            <thead>
            <tr>
                <th>Değerlendirme Ölçütü</th>
                <th>Design Pattern Olmadan (if / elseif)</th>
                <th>Strategy Pattern Kullanarak</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><strong>Kod Okunabilirliği</strong></td>
                <td>Ödeme yöntemleri arttıkça tek metot uzar ve karmaşıklaşır.</td>
                <td>Her ödeme yöntemi kendi küçük ve net sınıfında yer alır.</td>
            </tr>
            <tr>
                <td><strong>Sürdürülebilirlik</strong></td>
                <td>Bir yöntemdeki değişiklik diğer koşulların bulunduğu dosyayı etkiler.</td>
                <td>Sınıflar izoledir; hata riski tek sınıfla sınırlı kalır.</td>
            </tr>
            <tr>
                <td><strong>Genişletilebilirlik</strong></td>
                <td>Yeni ödeme için mevcut <code>if/elseif</code> bloğu değiştirilmelidir (OCP ihlali).</td>
                <td>Yeni sınıf yazıp arayüzü uygulamak yeterlidir (Open/Closed uyumlu).</td>
            </tr>
            <tr>
                <td><strong>Bağımlılık Yönetimi</strong></td>
                <td>İstemci tüm ödeme algoritmalarının detayına doğrudan bağlıdır.</td>
                <td>Bağlam yalnızca <code>PaymentStrategyInterface</code> soyutlamasına bağlıdır.</td>
            </tr>
            <tr>
                <td><strong>Kod Tekrarları</strong></td>
                <td>Farklı yerlerde benzer <code>if/elseif</code> kontrolleri tekrarlanmaya açıktır.</td>
                <td>Mantık tek strateji sınıfında toplanır, her yerden yeniden kullanılır.</td>
            </tr>
            </tbody>
        </table>
    </div>
@endsection
