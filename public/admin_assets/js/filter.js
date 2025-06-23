/**
 * ==========================================
 * JAVASCRIPT FILTER - FILTER PRODUK BERDASARKAN KATEGORI
 * ==========================================
 * 
 * File ini berisi fungsi untuk memfilter produk berdasarkan kategori
 * Menggunakan event listener untuk tab kategori dan manipulasi DOM
 * Filter ini memungkinkan user untuk melihat produk berdasarkan kategori tertentu
 * 
 * Cara kerja:
 * 1. User mengklik tab kategori
 * 2. JavaScript mengambil teks dari tab yang diklik
 * 3. Membandingkan dengan kategori produk
 * 4. Menampilkan/menyembunyikan produk sesuai kategori
 */

// 
// EVENT LISTENER UNTUK MENUNGGU DOM LOADED
// ========================================
// DOMContentLoaded memastikan script dijalankan setelah HTML selesai dimuat
// Ini penting agar semua elemen HTML sudah tersedia sebelum JavaScript dijalankan
// 
document.addEventListener("DOMContentLoaded", function () {
    // 
    // SELEKTOR UNTUK ELEMEN-ELEMEN YANG DIBUTUHKAN
    // ============================================
    // querySelectorAll memilih semua elemen yang sesuai dengan selector
    // .sub-category .tab memilih semua tab dalam container sub-category
    // .produk-card memilih semua card produk yang akan difilter
    // 
    const tabs = document.querySelectorAll(".sub-category .tab");  // Semua tab kategori
    const cards = document.querySelectorAll(".produk-card");  // Semua card produk

    // 
    // LOOP UNTUK SETIAP TAB KATEGORI
    // ===============================
    // forEach akan menjalankan fungsi untuk setiap tab yang ditemukan
    // Setiap tab akan mendapat event listener untuk menangani klik
    // 
    tabs.forEach((tab) => {
        // 
        // EVENT LISTENER UNTUK KLIK TAB
        // =============================
        // addEventListener menambahkan fungsi yang akan dijalankan saat tab diklik
        // Function ini akan menangani logika filter produk
        // 
        tab.addEventListener("click", function () {
            // 
            // MENGHAPUS KELAS ACTIVE DARI SEMUA TAB
            // =====================================
            // Loop melalui semua tab dan hapus kelas 'active'
            // classList.remove() menghapus kelas CSS dari elemen
            // Ini memastikan hanya satu tab yang aktif pada satu waktu
            // 
            tabs.forEach((t) => t.classList.remove("active"));
            
            // 
            // MENAMBAHKAN KELAS ACTIVE KE TAB YANG DIKLIK
            // ===========================================
            // classList.add() menambahkan kelas 'active' ke tab yang diklik
            // Kelas 'active' akan memberikan styling visual yang berbeda
            // Biasanya berupa perubahan warna background atau border
            // 
            tab.classList.add("active");

            // 
            // MENGAMBIL TEKS KATEGORI DARI TAB
            // ================================
            // textContent mengambil teks yang ada di dalam tab
            // toLowerCase() mengubah teks menjadi huruf kecil
            // Ini untuk memastikan perbandingan yang konsisten
            // 
            const category = tab.textContent.toLowerCase();

            // 
            // LOOP UNTUK SETIAP CARD PRODUK
            // ==============================
            // forEach akan menjalankan fungsi untuk setiap card produk
            // Setiap card akan dicek apakah sesuai dengan kategori yang dipilih
            // 
            cards.forEach((card) => {
                // 
                // MENGAMBIL JUDUL PRODUK DARI CARD
                // ================================
                // querySelector("h3") mencari elemen h3 di dalam card
                // textContent mengambil teks judul produk
                // toLowerCase() mengubah menjadi huruf kecil untuk perbandingan
                // 
                const title = card
                    .querySelector("h3")  // Mencari elemen h3 dalam card
                    .textContent.toLowerCase();  // Mengambil teks dan ubah ke lowercase

                // 
                // LOGIKA FILTER PRODUK
                // =====================
                // Jika kategori adalah "semua" atau judul produk mengandung kategori
                // maka card akan ditampilkan, jika tidak akan disembunyikan
                // 
                if (category === "semua" || title.includes(category)) {
                    // 
                    // MENAMPILKAN CARD PRODUK
                    // ========================
                    // style.display = "flex" menampilkan card dengan layout flexbox
                    // Flexbox memastikan card tetap memiliki layout yang rapi
                    // Card akan terlihat normal di halaman
                    // 
                    card.style.display = "flex";  // Menampilkan card dengan layout flex
                } else {
                    // 
                    // MENYEMBUNYIKAN CARD PRODUK
                    // ===========================
                    // style.display = "none" menyembunyikan card dari halaman
                    // Card tidak akan terlihat dan tidak mengambil ruang
                    // Ini efektif untuk menyembunyikan elemen tanpa menghapusnya
                    // 
                    card.style.display = "none";  // Menyembunyikan card
                }
            });
        });
    });
});
