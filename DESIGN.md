---
name: Ruang Puan
description: Platform digital untuk keselamatan, pendampingan, dan pemberdayaan perempuan. Tenang, hangat, rapi.
colors:
  plum: "#53364B"
  mauve: "#80677D"
  lilac: "#C8B5C5"
  ivory: "#F6F2EF"
  sand: "#E9DED7"
  sage: "#D9DDCF"
  plum-dark: "#3F2639"
  mauve-dark: "#6B5367"
  soft: "#F3EDE9"
  line: "#EBE1DB"
  line-strong: "#D8CBD6"
  muted: "#6F5A69"
  success: "#1F7A63"
  warning: "#B9862A"
  danger: "#B3261E"
  info: "#2D6CB5"
typography:
  primary:
    fontFamily: "Manrope, ui-sans-serif, system-ui, sans-serif"
    usage: "Seluruh UI: navigasi, judul, isi, statistik, tombol, label"
  accent:
    fontFamily: "Newsreader, Georgia, serif"
    usage: "Aksen editorial: wordmark logo, isi artikel, satu kata miring di judul halaman"
rounded:
  control: 12px
  card: 16px
  pill: 9999px
components:
  button-primary:
    backgroundColor: "{colors.plum}"
    hoverBackgroundColor: "{colors.plum-dark}"
    textColor: "#FFFFFF"
    rounded: "{rounded.pill}"
  button-secondary:
    backgroundColor: "transparent"
    borderColor: "{colors.line-strong}"
    textColor: "{colors.plum}"
    rounded: "{rounded.pill}"
  chat-bubble-own:
    backgroundColor: "{colors.plum}"
    textColor: "#FFFFFF"
  chat-bubble-other:
    backgroundColor: "{colors.sand}"
    textColor: "{colors.plum}"
---

# Ruang Puan: DESIGN.md

## Overview

Ruang Puan dipakai perempuan yang mungkin sedang mengalami kekerasan, mencari konselor, atau ingin tahu haknya. Tampilannya harus terasa aman dan memberi kendali: tenang, hangat, terang, rapi. Bukan murung, bukan riang berlebihan, dan tidak terlihat seperti template.

Tagline: "Ruang untuk didengar." Pesan hero: "Ada ruang untukmu."

## Colors

Palet utama: **Muted Plum `#53364B`**, **Dusty Mauve `#80677D`**, **Soft Lilac `#C8B5C5`**. Pendukung: **Warm Ivory `#F6F2EF`**, **Warm Sand `#E9DED7`**, **Soft Sage `#D9DDCF`**. Warna lain adalah turunan.

- **plum**: teks utama, judul, tombol utama (putih di atasnya 10,5:1), header gelap, gelembung chat milikmu. Hover tombol ke **plum-dark**.
- **mauve**: aksen, garis fokus input, ikon. Putih di atasnya 5,1:1. Untuk teks kecil pakai **mauve-dark** (6,2:1 di atas ivory), jangan mauve polos.
- **lilac**: aksen teks di atas latar plum (5,4:1). Bukan untuk teks di atas latar terang.
- **ivory** (token `page`): latar dominan hampir di semua layar.
- **sand**: panel, chip, gelembung chat lawan bicara. **sage**: aksen lembut, ikon bernuansa positif.
- **soft**, **line**, **line-strong**, **muted**: turunan untuk permukaan, pembatas tipis, dan teks sekunder (5,6:1 di atas ivory).
- Status (success hijau kebiruan, warning kuning, danger merah, info biru) memakai warna fungsional agar tidak tertukar dengan warna brand.

Kontras minimum: teks biasa 4,5:1, teks besar 3:1. Di Tailwind dipakai lewat kelas seperti `bg-plum`, `text-mauve-dark`, `border-line` (token di `resources/css/app.css`).

## Typography

**Manrope** untuk seluruh antarmuka. **Newsreader** hanya sebagai aksen editorial: wordmark logo, isi artikel, dan satu kata miring di judul halaman (contoh: "Ada ruang *untukmu.*", "Riwayat *laporan*").

## Layout

Lebar maksimum 1280px. Hero dua kolom di desktop, satu kolom di HP. Layanan sebagai baris editorial bernomor dengan pembatas tipis. Statistik akun dalam satu panel ringkas, angka dua digit. Header halaman berupa judul besar rata kiri di atas ivory, deskripsi singkat, dan aksi di kanan; tanpa banner gelap penuh dan tanpa badge kecil di atas judul. Kolom cari dan filter langsung di atas konten, tanpa kotak pembungkus.

## Elevation & Depth

Datar. Kedalaman dari pembatas tipis dan pergantian warna latar. Bayangan hanya untuk dropdown dan modal.

## Shapes

Lembut tapi rapi. Tombol, chip filter, dan kolom cari berbentuk pill. Input 12px, panel 16px. Foto hero berbentuk lengkung (arch), bukan kotak.

## Components

- Tombol utama plum solid, tombol sekunder berborder tipis.
- Ikon: SVG garis dengan ketebalan sama. Tidak ada emoji.
- Chat: pesanmu di kanan (plum), lawan bicara di kiri (sand), pesan beruntun dikelompokkan, jam di tiap gelembung, Enter mengirim.
- Logo: lingkaran Muted Plum dengan teratai garis ivory, wordmark "Ruang Puan" (Newsreader) dan tagline miring. Dipakai lewat komponen `<x-logo />`.
- Gambar artikel edukasi: diunggah admin per artikel (kolom `gambar`). Tanpa gambar, tampil panel polos berwarna soft, tidak memakai foto stok.

## Do's and Don'ts

Lakukan: prioritaskan fungsi, hierarki, dan ruang kosong; teks singkat, hangat, manusiawi; semua tombol dan link berfungsi.

Jangan: gradient, blob dekoratif, emoji, panah dekoratif di teks, badge kecil huruf kapital di atas judul, bayangan tebal, foto stok yang tidak relevan, angka atau klaim yang dikarang, dan menyentuh logika aplikasi saat merapikan tampilan.
