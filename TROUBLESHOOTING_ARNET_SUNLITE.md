# Troubleshooting Arnet + Sunlite DMX Connection

## Quick Checklist

- [ ] Kabel USB tersambung dengan baik
- [ ] Driver Arnet sudah terinstall
- [ ] Device terdeteksi di Device Manager (tidak ada error)
- [ ] Sunlite DMX Output sudah diaktifkan di Settings
- [ ] Interface type yang dipilih sesuai dengan hardware Arnet
- [ ] COM Port sudah benar (kalau pakai USB)
- [ ] Universe setting match antara Sunlite dan hardware
- [ ] LED indicator di Arnet menyala/berkedip

## Langkah Troubleshooting Detail

### 1. Cek Hardware Connection
```
- Colokkan USB Arnet ke PC
- Buka Device Manager (devmgmt.msc)
- Lihat di "Ports (COM & LPT)"
- Catat nomor COM port (misal: COM3, COM4)
```

### 2. Install/Update Driver
- Download driver Arnet dari website resmi
- Install driver sesuai model hardware
- Restart PC setelah install driver
- Colok ulang USB Arnet

### 3. Konfigurasi Sunlite Suite

#### Method A: USB DMX Mode
1. Buka Sunlite Suite
2. Menu → **Setup** → **DMX Input/Output Settings**
3. Pilih interface: **SUITE2-FC** atau **SUITE2-BC** atau **USBDMX**
4. Set Port ke COM port yang terdeteksi (misal COM3)
5. ✓ Enable **Output**
6. Click **OK**
7. Restart Sunlite

#### Method B: Art-Net Mode (kalau Arnet support)
1. Hubungkan Arnet ke jaringan (via Ethernet jika ada)
2. Pastikan PC dan Arnet dalam subnet yang sama
3. Sunlite → **Setup** → **Art-Net/sACN Settings**
4. ✓ Enable **Art-Net Output**
5. Set IP dan Universe (default: Universe 0 atau 1)
6. Click **OK**

### 4. Test Output DMX

1. Buka **DMX Monitor** di Sunlite (View → DMX Monitor)
2. Pilih Universe 1
3. Coba gerakkan slider fixture atau master
4. Lihat apakah nilai channel DMX berubah (0-255)
5. Cek LED di hardware Arnet (harus berkedip saat ada data)

### 5. Verifikasi Fixture Patching

```
Sunlite → Patch → Easy View
- Pastikan fixture sudah di-patch ke address DMX yang benar
- Misal: LAMPU CIRCLE II → Address 1-10 (10 channels)
- Universe harus match dengan output interface
```

### 6. Common Issues & Solutions

| Problem | Solution |
|---------|----------|
| Device not detected | Install/reinstall driver Arnet, coba port USB lain |
| COM port tidak muncul | Cek Device Manager, disable-enable device |
| LED Arnet tidak nyala | Cek power supply, cek kabel USB |
| LED nyala tapi DMX tidak keluar | Cek terminator di ujung kabel DMX (120 ohm) |
| Fixture tidak respond | Cek address DMX di fixture fisik, cek universe |
| Koneksi putus-putus | Ganti kabel USB, coba disable power saving USB |

## Alternative: Test dengan Software Lain

Untuk memastikan hardware Arnet OK, test dengan software lain:
- **QLC+** (gratis, open source)
- **DMXControl** (gratis)
- **Freestyler** (gratis)

Kalau di software lain bisa konek, berarti masalah di konfigurasi Sunlite.

## Kontak Support

Jika masih tidak bisa:
1. Screenshot error message/Device Manager
2. Note model Arnet interface (misal: Arnet DMX-512)
3. Versi Sunlite Suite yang dipakai
4. Contact support Arnet atau Sunlite
