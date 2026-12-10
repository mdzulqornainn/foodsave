# Deploy FoodSave ke VPS Azure dengan Docker

Hasil akhir: FoodSave berjalan di `https://domainmu`. Sertifikat HTTPS dibuat otomatis, aplikasi bisa di-install, dan notifikasi pengingat H-3 dan H-1 terkirim jam 07.00, 12.00 dan 18.00 WIB.

Container yang berjalan:

| Container   | Isi                                                              |
|-------------|------------------------------------------------------------------|
| `web`       | Caddy: HTTPS otomatis (Let's Encrypt) dan file statis            |
| `app`       | PHP-FPM: aplikasi Laravel, menjalankan migrasi saat start        |
| `scheduler` | `php artisan schedule:work`: kirim notifikasi jam 07/12/18.00  |
| `db`        | MySQL 8, datanya disimpan di volume `db-data`                    |

---

## 1. Yang perlu disiapkan

- **Domain atau subdomain**, misalnya `foodsave.domainmu.com`. HTTPS **wajib** supaya aplikasi bisa di-install dan notifikasi push berjalan, dan sertifikat HTTPS butuh domain (tidak bisa hanya IP).
- **Akun Azure.**
- **Kode proyek di Git** (GitHub/GitLab), atau salin manual ke server dengan `scp`.

## 2. Buat VM di Azure

1. Azure Portal → **Virtual machines → Create**.
   - Image: **Ubuntu Server 22.04 LTS** atau 24.04
   - Size: minimal **B1ms** (1 vCPU, 2 GB RAM). B1s (1 GB) bisa kehabisan RAM saat build.
   - Authentication: **SSH public key**
   - Inbound ports: centang **SSH (22), HTTP (80), HTTPS (443)**
2. Setelah jadi, catat **Public IP address**-nya.
3. Kalau port 80/443 lupa dibuka: VM → **Networking → Add inbound port rule**, lalu buka TCP 80 dan 443.
4. Di pengelola DNS domainmu, buat **A record**: `foodsave.domainmu.com` → `IP publik VM`.

## 3. Pasang Docker di VM

```bash
ssh azureuser@IP_PUBLIK_VM

curl -fsSL https://get.docker.com | sudo sh
sudo usermod -aG docker $USER
exit   # keluar lalu SSH lagi agar grup docker aktif
```

## 4. Ambil kode dan siapkan `.env`

```bash
git clone https://github.com/AKUNMU/foodsave.git
cd foodsave
cp .env.production.example .env
nano .env
```

Isi minimal di `.env`:
- `DOMAIN` dan `APP_URL`: domainmu (APP_URL diawali `https://`)
- `DB_PASSWORD` dan `DB_ROOT_PASSWORD`: password acak yang panjang
- `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`: akun admin pertama

Lalu buat **APP_KEY** dan **kunci notifikasi (VAPID)**:

```bash
docker compose build app

docker compose run --rm --no-deps --entrypoint php app artisan key:generate --show
# salin hasilnya ke APP_KEY= di .env

docker compose run --rm --no-deps --entrypoint php app artisan foodsave:vapid
# salin kedua baris hasilnya ke VAPID_PUBLIC_KEY= dan VAPID_PRIVATE_KEY= di .env
```

> Kunci VAPID **jangan diganti** setelah aplikasi dipakai. Kalau diganti, semua perangkat harus mengaktifkan notifikasi lagi.

## 5. Jalankan

```bash
docker compose up -d --build
docker compose exec app php artisan db:seed --force   # membuat akun admin dari .env
```

Buka `https://foodsave.domainmu.com`. Sertifikat HTTPS dibuat otomatis dalam 1–2 menit pertama.

Seeder di produksi **hanya** membuat akun admin. Pengguna contoh dan password `12345678` tidak ikut dibuat.

---

## Perintah sehari-hari

```bash
docker compose ps                         # status container
docker compose logs -f app                # log aplikasi
docker compose logs -f scheduler          # log pengiriman notifikasi
docker compose exec app php artisan foodsave:kirim-pengingat   # kirim pengingat sekarang (uji)
```

**Update aplikasi** setelah ada perubahan kode:

```bash
git pull
docker compose up -d --build   # migrasi database berjalan otomatis
```

**Backup database:**

```bash
docker compose exec db sh -c 'mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" foodsave' > backup-$(date +%F).sql
```

## Jika ada masalah

| Gejala | Penyebab umum |
|--------|---------------|
| Situs tidak bisa dibuka / HTTPS gagal | DNS belum mengarah ke IP VM, atau port 80/443 belum dibuka di Azure. Cek `docker compose logs web`. |
| `APP_KEY kosong` | Langkah 4 (key:generate) belum dilakukan. |
| Container `app` terus restart | Lihat `docker compose logs app`. Biasanya password DB di `.env` salah. |
| Notifikasi tidak muncul | Cek `VAPID_*` di `.env`, lalu `docker compose up -d` agar terbaca. Pastikan izin notifikasi di browser diberikan. |
| Mengubah `.env` tidak berpengaruh | Jalankan `docker compose up -d` (container dibuat ulang dan config di-cache ulang). |
