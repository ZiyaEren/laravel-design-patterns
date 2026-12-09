# Laravel Tasarım Desenleri (Design Patterns) Uygulaması

Bu proje, **"Tasarım Desenleri (Design Patterns) ve Laravel Uygulamaları"** ödevi kapsamında hazırlanmış sade, anlaşılır ve çalışır bir **Sipariş, Ödeme ve Bildirim Sistemi** uygulamasıdır.

## Kullanılan Tasarım Desenleri

1. **Strategy Pattern (`app/Patterns/Strategy/`)**
   - **Problem:** Ödeme yöntemlerinin (Kredi Kartı, Havale/EFT, Dijital Cüzdan) tek bir `if / elseif` bloğuna sıkışmasını önlemek.
   - **Çözüm:** `PaymentStrategyInterface` arayüzü ve her yöntem için ayrı strateji sınıfları (`CreditCardPayment`, `BankTransferPayment`, `DigitalWalletPayment`) ile `PaymentContext`.

2. **Factory Method Pattern (`app/Patterns/Factory/`)**
   - **Problem:** Bildirim kanalına göre nesne oluşturma mantığını istemci kodundan ayırmak.
   - **Çözüm:** `NotificationInterface`, somut bildirim sınıfları (`EmailNotification`, `SmsNotification`, `PushNotification`) ve `NotificationFactory`.

3. **Observer Pattern (`app/Observers/OrderObserver.php`)**
   - **Problem:** Yeni sipariş kaydedildiğinde bildirim gönderme ve loglama sorumluluğunu Controller/Model içinden ayırmak.
   - **Çözüm:** `AppServiceProvider` içinde `Order::observe(OrderObserver::class)` ile kayıtlı `OrderObserver`, her yeni sipariş oluştuğunda `NotificationFactory` üzerinden bildirim üretir ve `notification_logs` tablosuna kaydeder.

4. **Karşılaştırmalı Kod Analizi (`app/Patterns/Comparison/`)**
   - `WithoutPatternPaymentService` sınıfı aynı ödeme problemini tasarım deseni kullanmadan `if / elseif` zinciri ile çözer.
   - `/comparison` rotası üzerinden Strategy Pattern ile yan yana canlı olarak karşılaştırılabilir.

## Klasör Yapısı (Özet)

```text
app/
├── Http/Controllers/OrderController.php
├── Models/
│   ├── Order.php
│   └── NotificationLog.php
├── Observers/OrderObserver.php
├── Patterns/
│   ├── Comparison/WithoutPatternPaymentService.php
│   ├── Factory/
│   │   ├── NotificationInterface.php
│   │   ├── EmailNotification.php
│   │   ├── SmsNotification.php
│   │   ├── PushNotification.php
│   │   └── NotificationFactory.php
│   └── Strategy/
│       ├── PaymentStrategyInterface.php
│       ├── CreditCardPayment.php
│       ├── BankTransferPayment.php
│       ├── DigitalWalletPayment.php
│       └── PaymentContext.php
└── Providers/AppServiceProvider.php
```

## Gereksinimler

- PHP >= 8.2 (SQLite eklentisi aktif: `pdo_sqlite`, `sqlite3`)
- Composer

## Kurulum ve Çalıştırma

### 1. Tek Tıkla Çalıştırma (Windows — Önerilen)

Bilgisayarınızda PHP veya Composer kurulu değilse bile doğrudan **`CALISTIR.bat`** dosyasına çift tıklamanız yeterlidir. İlk çalıştırmada taşınabilir PHP 8.3 ve proje bağımlılıkları otomatik hazırlanır, veritabanı kurulur ve tarayıcı otomatik açılır. Ayrıntılı anlatım için `NASIL_CALISTIRILIR.txt` dosyasına bakabilirsiniz.

### 2. Manuel Kurulum ve Çalıştırma

```bash
# 1. Bağımlılıkları yükleyin
composer install

# 2. Ortam dosyasını oluşturun
cp .env.example .env

# 3. Uygulama anahtarını üretin
php artisan key:generate

# 4. SQLite veritabanı dosyasını oluşturun (Windows PowerShell)
New-Item -ItemType File -Force database/database.sqlite

# 5. Tabloları oluşturun ve örnek verileri yükleyin
php artisan migrate --seed

# 6. Uygulamayı başlatın
php artisan serve
```

Tarayıcıdan aşağıdaki adresleri açabilirsiniz:
- Ana Sayfa (Sipariş, Ödeme ve Observer Bildirim Logları): `http://127.0.0.1:8000`
- Karşılaştırmalı Kod Analizi: `http://127.0.0.1:8000/comparison`

## Testleri Çalıştırma

```bash
php artisan test
```
