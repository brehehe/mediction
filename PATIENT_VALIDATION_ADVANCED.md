# Advanced Patient Validation System

## Overview

Sistem validasi patient yang telah diperbarui untuk `AdminConsultationPatientIndex` memungkinkan penggunaan phone number dan email yang sama jika ada perbedaan signifikan pada kriteria identitas lainnya.

## Aturan Validasi

### 1. NIK (Identity Card) - Validasi Ketat
- **Aturan**: NIK harus unik dalam company yang sama
- **Pengecualian**: NIK yang sama diizinkan jika kombinasi nama + status identity_card_mother berbeda
- **Contoh**:
  - NIK: `1234567890123456`, Nama: "John Doe", Status: "NIK Sendiri" ❌ (tidak boleh duplikat)
  - NIK: `1234567890123456`, Nama: "Jane Doe", Status: "NIK Sendiri" ✅ (nama berbeda)
  - NIK: `1234567890123456`, Nama: "John Doe", Status: "NIK Ibu" ✅ (status berbeda)

### 2. Phone & Email - Validasi Fleksibel
- **Aturan**: Phone/Email dapat digunakan berulang jika ada perbedaan pada:
  - Company ID
  - Nama (case insensitive)
  - NIK (Identity Card)
  - Status identity_card_mother

## Kriteria Perbedaan Signifikan

Sistem mengecek perbedaan pada 4 kriteria utama:

### 1. Company ID
```php
if ($existingUser->company_id !== $currentCompanyId) {
    return true; // Diizinkan - company berbeda
}
```

### 2. Nama
```php
$nameMatch = strtolower(trim($this->name)) === strtolower(trim($existingUser->name));
if (!$nameMatch) {
    return true; // Diizinkan - nama berbeda
}
```

### 3. NIK (Identity Card)
```php
$existingIdentityCard = Crypt::decryptString($existingUser->userDetail->identity_card);
$identityCardMatch = $existingIdentityCard === $this->identity_card;
if (!$identityCardMatch) {
    return true; // Diizinkan - NIK berbeda
}
```

### 4. Status Identity Card Mother
```php
$existingIdentityCardMother = $existingPatient->identity_card_mother;
$identityCardMotherMatch = $existingIdentityCardMother === $this->identity_card_mother;
if (!$identityCardMotherMatch) {
    return true; // Diizinkan - status berbeda
}
```

## Contoh Skenario

### Skenario 1: Phone Number Sharing - DIIZINKAN
```
User A: Phone: 081234567890, Nama: "John Doe", NIK: "1111****1111"
User B: Phone: 081234567890, Nama: "Jane Doe", NIK: "2222****2222"
```
**Result**: ✅ Diizinkan karena nama dan NIK berbeda

### Skenario 2: Email Sharing - DIIZINKAN
```
User A: Email: "contact@family.com", Nama: "John Doe", Status: "NIK Sendiri"
User B: Email: "contact@family.com", Nama: "John Doe", Status: "NIK Ibu"
```
**Result**: ✅ Diizinkan karena status identity_card_mother berbeda

### Skenario 3: Phone Sharing - DITOLAK
```
User A: Phone: 081234567890, Nama: "John Doe", NIK: "1111****1111", Status: "NIK Sendiri"
User B: Phone: 081234567890, Nama: "John Doe", NIK: "1111****1111", Status: "NIK Sendiri"
```
**Result**: ❌ Ditolak karena semua kriteria sama

## Testing

Gunakan command berikut untuk test validasi:

```bash
php artisan test:consultation-patient-validation-advanced \
    --phone="081234567890" \
    --email="test@example.com" \
    --name="John Doe" \
    --identity-card="1234567890123456" \
    --identity-card-mother="false" \
    --company-id="1"
```

## Implementation Details

### Method Utama

1. **`validateUniquePatientInCompany()`**
   - Router utama untuk validasi
   - Memisahkan validasi NIK (ketat) dan phone/email (fleksibel)

2. **`validateIdentityCardUniqueness()`**
   - Validasi ketat untuk NIK
   - Mengecek kombinasi NIK + nama + status

3. **`hasSignificantDifference()`**
   - Mengecek perbedaan signifikan antar user
   - Return true jika ada perbedaan (diizinkan)
   - Return false jika tidak ada perbedaan (ditolak)

### Database Tables

1. **users**: `name`, `phone`, `email`, `company_id`
2. **user_details**: `identity_card` (encrypted)
3. **patients**: `identity_card_mother`, `user_id`

## Error Messages

```php
// NIK conflict
"Kombinasi NIK '1234567890123456', nama 'John Doe', dan status 'NIK Sendiri' sudah digunakan oleh pasien lain"

// Phone conflict
"Nomor Telepon '081234567890' sudah digunakan oleh pasien dengan identitas yang sama: John Doe"

// Email conflict
"Email 'test@example.com' sudah digunakan oleh pasien dengan identitas yang sama: John Doe"
```

## Logging

Sistem mencatat semua proses validasi untuk debugging:

```php
Log::info("Validating patient uniqueness", [
    'field' => $field,
    'value' => $value,
    'company_id' => $companyId,
    'current_name' => $this->name,
    'current_identity_card' => $this->identity_card,
    'current_identity_card_mother' => $this->identity_card_mother
]);
```

## Migration Notes

Validasi ini kompatibel dengan data existing dan tidak memerlukan migration tambahan. System akan:

1. Decrypt NIK yang sudah ada untuk perbandingan
2. Handle data yang tidak lengkap dengan graceful fallback
3. Cleanup orphaned records secara otomatis
