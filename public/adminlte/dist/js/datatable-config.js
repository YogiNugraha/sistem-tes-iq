/**
 * DataTables Global Configuration (Opt-In by ID)
 *
 * Untuk mengaktifkan DataTables pada sebuah table:
 * 1. Tambahkan id unik pada element <table>, contoh: id="table-peserta"
 * 2. Daftarkan id tersebut di array DATATABLE_IDS di bawah
 * 3. (Opsional) Tambahkan config khusus di DATATABLE_CUSTOM_CONFIG
 *
 * Table yang TIDAK terdaftar di sini TIDAK akan diinisialisasi DataTables.
 * Table yang butuh config sangat berbeda (misal: AJAX, custom filter) bisa
 * di-init manual di script view masing-masing — cukup jangan daftarkan di sini.
 */
$(function () {
  // ========================================
  // DAFTAR TABLE ID YANG DIAKTIFKAN DATATABLES
  // ========================================
  var DATATABLE_IDS = [
    "#table-peserta", // Kelola Peserta
    "#table-kelompok", // Kelompok
    "#table-paket-ujian", // Paket Ujian
    "#table-jadwal-ujian", // Jadwal Ujian
    "#table-bank-kategori", // Bank Soal - Kategori
    "#table-peserta-ujian", // Peserta Ujian
    "#table-koreksi-jadwal",
    "#table-koreksi-peserta",
  ];

  // ========================================
  // CONFIG KHUSUS PER TABLE (opsional)
  // Jika tidak didaftarkan, akan pakai DEFAULT_CONFIG
  // ========================================
  var DATATABLE_CUSTOM_CONFIG = {
    // Contoh:
    // '#table-peserta': { pageLength: 50 },
  };

  // ========================================
  // DEFAULT CONFIG
  // ========================================
  var DEFAULT_CONFIG = {
    paging: true,
    lengthChange: false,
    searching: true,
    ordering: false,
    info: true,
    autoWidth: false,
    responsive: false,
    scrollX: true,
    scrollY: "60vh",
    scrollCollapse: true,
    pageLength: 100,
    dom:
      "<'row mb-2'<'col-md-6'B><'col-md-6'f>>" +
      "<'row'<'col-12'tr>>" +
      "<'row'<'col-md-5'i><'col-md-7'p>>",
    buttons: [
      { extend: "copy", className: "btn btn-secondary btn-sm" },
      { extend: "excel", className: "btn btn-secondary btn-sm" },
      { extend: "pdf", className: "btn btn-secondary btn-sm" },
      { extend: "print", className: "btn btn-secondary btn-sm" },
    ],
    language: {
      search: "Cari:",
      lengthMenu: "Tampilkan _MENU_ data",
      zeroRecords: "Tidak ada data yang ditemukan",
      info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
      infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
      infoFiltered: "(disaring dari _MAX_ total data)",
      paginate: {
        first: "Awal",
        last: "Akhir",
        next: "Lanjut",
        previous: "Mundur",
      },
    },
  };

  // ========================================
  // INISIALISASI
  // ========================================
  DATATABLE_IDS.forEach(function (id) {
    var $table = $(id);
    if ($table.length > 0) {
      var customConfig = DATATABLE_CUSTOM_CONFIG[id] || {};
      $table.DataTable($.extend(true, {}, DEFAULT_CONFIG, customConfig));
    }
  });
});
