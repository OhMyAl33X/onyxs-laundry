
<?php

// Memastikan hanya petugas yang dapat mengakses halaman ini.
Auth::requireRole('petugas');

// Mengarahkan petugas langsung ke daftar pekerjaan.
header('Location: index.php?page=staff-orders');
exit;
