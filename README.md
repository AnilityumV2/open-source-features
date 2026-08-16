# Open Source Feature Pack

🇹🇷 **Türkçe**

Bu paket, daha büyük ve özel bir projeden ayrıştırılmış, yeniden kullanılabilir özellikleri içerir.
Özel Animius sitesi ve özel kaynak kodları bu pakete dahil değildir.

## İçerik

- `features/chat` — Oda / DM altyapısı ve mesajlaşma
- `features/social` — Arkadaş bulma ve düşünceler / sosyal gönderiler
- `features/lists` — Kullanıcı listeleri ve liste yönetimi
- `features/gamification` — Liderlik tablosu ve nameplate sistemi
- `features/profile-link` — Genel profil yönlendirme sistemi
- `features/world-map` — Topluluk / dünya haritası özelliği

## Özellikle çıkarılanlar

- Özel Animius sitesi ve marka dosyaları
- Giriş / kayıt ve özel kimlik doğrulama sistemi
- Admin panelleri
- Özel API'ler
- AI / Groq / Claude proxy kodları
- Google OAuth bilgileri
- Veritabanı şifreleri
- Backblaze B2 bilgileri ve özel depolama kodları
- Özel yapılandırma dosyaları
- Hukuki / politika sayfaları
- Anime izleme ve yükleme altyapısı
- Özel migration scriptleri
- Geçici / gereksiz dosyalar

## Kurulum

1. `includes/config.example.php` dosyasını `includes/config.php` olarak kopyalayın.
2. `APP_DB_HOST`, `APP_DB_NAME`, `APP_DB_USER`, `APP_DB_PASS` ve `APP_URL` ortam değişkenlerini ayarlayın.
3. Kullanacağınız özelliğin ihtiyaç duyduğu veritabanı tablolarını oluşturun.
4. Dosyaları kendi giriş / kullanıcı sisteminize entegre edin.
5. Her endpoint'i public kullanıma açmadan önce güvenlik açısından inceleyin.

Bu paket tek başına çalışan bir uygulama değil, yeniden kullanılabilir kaynak kodu özellikleri paketidir.


---

🇬🇧 **English**

This package contains selected, reusable features extracted from a larger private project.
The private Animius website and its proprietary source code are **not included**.

## Included

- `features/chat` — Room / DM infrastructure and messaging
- `features/social` — Friend discovery and thoughts / social posts
- `features/lists` — User lists and list management
- `features/gamification` — Leaderboard and nameplate system
- `features/profile-link` — Generic profile deep-link system
- `features/world-map` — Community / world map feature

## Intentionally Removed

- Private Animius website and branding files
- Authentication and registration
- Admin panels
- Private APIs
- AI / Groq / Claude proxy code
- Google OAuth credentials
- Database credentials
- Backblaze B2 credentials and private storage code
- Private configuration files
- Legal / policy pages
- Anime streaming and upload infrastructure
- Private migration scripts
- Temporary / unnecessary files

## Setup

1. Copy `includes/config.example.php` to `includes/config.php`.
2. Configure `APP_DB_HOST`, `APP_DB_NAME`, `APP_DB_USER`, `APP_DB_PASS`, and `APP_URL` as environment variables.
3. Create the database tables required by the feature you want to use.
4. Integrate the files with your own authentication / user system.
5. Review every endpoint for security before exposing it publicly.

This package is not a standalone application. It is a collection of reusable source-code features.
