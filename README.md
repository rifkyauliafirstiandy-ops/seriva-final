# Ease – Platform Kesehatan Mental dengan AI Pendamping

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/tailwindcss-06B6D4?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Google AI](https://img.shields.io/badge/Google_AI-4285F4?style=for-the-badge&logo=google&logoColor=white)

> 🌿 *"Your mental wellness, just a chat away."*  
> Ease adalah platform digital yang membantu pengguna mencatat suasana hati, menulis jurnal, mendapatkan quotes harian, dan berbicara dengan AI pendamping empatik — semua dalam satu tempat yang aman dan nyaman.

---

## 🎯 Fitur Utama

✅ **Autentikasi User**  
- Register & login aman dengan Laravel Breeze

✅ **Mood Tracker**  
- Catat perasaan harian (senang, sedih, stres, dll)
- Disimpan di database per user

✅ **Jurnal Harian**  
- Tulis curhatan harian
- Auto-save per tanggal

✅ **Chatbot AI (Gemini)**  
- Berbicara dengan AI pendamping dari Google AI Studio
- Respons empatik & mendukung

✅ **Quotes Harian**  
- Dapatkan kutipan motivasi dari API (`quotable.io`)
- Fallback ke quotes internal jika offline

✅ **Statistik Mood**  
- Grafik perkembangan emosi mingguan (Chart.js)

✅ **Dark Mode Toggle**  
- Pengalaman nyaman di malam hari
- Preferensi disimpan di `localStorage`

---

## 🛠️ Teknologi yang Digunakan

| Komponen       | Teknologi                          |
|----------------|------------------------------------|
| Backend        | Laravel (PHP)                      |
| Frontend       | Blade, Tailwind CSS, Chart.js      |
| Database       | MySQL                              |
| AI             | Google AI Studio (Gemini Pro)      |
| HTTP Client    | Guzzle                             |
| Hosting        | Laravel Forge / Vercel / XAMPP     |

---

## 🚀 Cara Menjalankan Project

### 1. Clone Repository
```bash
git clone https://github.com/[username]/mind-ease.git
cd mind-ease