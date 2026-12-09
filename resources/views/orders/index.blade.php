@extends('layouts.app')

@section('title', 'Sipariş, Ödeme ve Bildirim Sistemi')

@section('content')
    <div class="card">
        <h2>Yeni Sipariş Oluştur (Strategy + Observer + Factory Method Akışı)</h2>
        <p class="muted" style="margin-top: 0;">
            Form gönderildiğinde ödeme <strong>Strategy Pattern</strong> ile işlenir; sipariş veritabanına kaydedildiğinde
            <strong>OrderObserver</strong> (Observer Pattern) otomatik tetiklenir ve <strong>NotificationFactory</strong> (Factory Method)
            ile seçilen kanaldan bildirim üretip log tablosuna yazar.
        </p>

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div>
                    <label for="customer_name">Müşteri Adı</label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', 'Ziya Eren Yılmaz') }}" required>
                </div>
                <div>
                    <label for="product_name">Ürün Adı</label>
                    <input type="text" id="product_name" name="product_name" value="{{ old('product_name', 'Mekanik Klavye') }}" required>
                </div>
                <div>
                    <label for="amount">Tutar (TL)</label>
                    <input type="number" step="0.01" min="1" id="amount" name="amount" value="{{ old('amount', '1500') }}" required>
                </div>
                <div>
                    <label for="payment_method">Ödeme Yöntemi (Strategy Pattern)</label>
                    <select id="payment_method" name="payment_method">
                        <option value="credit_card">Kredi Kartı (%2 Komisyon)</option>
                        <option value="bank_transfer">Havale / EFT (%0 Komisyon)</option>
                        <option value="digital_wallet">Dijital Cüzdan (Anında Onay)</option>
                    </select>
                </div>
                <div>
                    <label for="notification_channel">Bildirim Kanalı (Factory + Observer)</label>
                    <select id="notification_channel" name="notification_channel">
                        <option value="email">E-posta</option>
                        <option value="sms">SMS</option>
                        <option value="push">Push Bildirim</option>
                    </select>
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <button type="submit" style="width: 100%;">Siparişi Oluştur ve Öde</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Siparişler (Strategy Pattern Ödeme Sonuçları)</h2>
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Müşteri</th>
                <th>Ürün</th>
                <th>Tutar</th>
                <th>Ödeme Stratejisi</th>
                <th>Ödeme Sonucu</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->product_name }}</td>
                    <td>{{ number_format((float) $order->amount, 2, ',', '.') }} TL</td>
                    <td><span class="badge">{{ $order->payment_method }}</span></td>
                    <td>{{ $order->payment_result }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="muted">Henüz sipariş kaydı bulunmuyor.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Otomatik Bildirim Logları (Observer + Factory Method Çıktısı)</h2>
        <table>
            <thead>
            <tr>
                <th>Log #</th>
                <th>Sipariş #</th>
                <th>Üretilen Kanal (Factory)</th>
                <th>Otomatik Bildirim Mesajı (OrderObserver)</th>
                <th>Tarih</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>#{{ $log->order_id }}</td>
                    <td><span class="badge badge-green">{{ $log->channel }}</span></td>
                    <td>{{ $log->message }}</td>
                    <td class="muted">{{ $log->created_at?->format('d.m.Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="muted">Henüz bildirim logu oluşmadı.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
