<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'My IDP EBI';
$string['help_jp'] = 'Lihat keterangan aktivitas pembelajaran';
$string['help_jp_help'] = 'Lihat detail keterangan aktivitas pembelajaran pada kamus aktivitas pembelajaran';
$string['help_pembimbing'] = 'Informasi Pembimbing';
$string['help_pembimbing_help'] = 'Secara default kolom ini akan otomatis terisi oleh NIK Atasan Langsung Anda dari sistem. Namun, jika dalam program IDP ini Anda dibimbing oleh pembimbing lain di luar departemen, Anda dapat menginformasikannya ke LDC atau kordinator IDP.';

// Status kalimat
$string['myidpebi:actiontype_status0'] = 'draft';
$string['myidpebi:badge_status0'] = 'Draft / Pengajuan';
$string['myidpebi:desc_status0'] = 'Menunggu persetujuan rencana IDP dari Atasan Langsung.';

$string['myidpebi:actiontype_status1'] = 'approve_atasan';
$string['myidpebi:badge_status1'] = 'Disetujui / Berjalan';
$string['myidpebi:desc_status1'] = 'Disetujui Oleh Atasan.';

$string['myidpebi:actiontype_status2'] = 'verifikasi_atasan';
$string['myidpebi:badge_status2'] = 'Diverifikasi Atasan';
$string['myidpebi:desc_status2'] = 'Diverifikasi Oleh Atasan.';

$string['myidpebi:actiontype_status3'] = 'verifikasi_koordinator';
$string['myidpebi:badge_status3'] = 'Diverifikasi Koordinator IDP';
$string['myidpebi:desc_status3'] = 'Diverifikasi Koordinator IDP.';


$string['myidpebi:actiontype_reset_idp'] = 'reset_admin';
$string['myidpebi:reset_idp'] = 'Reset IDP kestatus awal.';
$string['myidpebi:manageidp'] = 'Mengelola IDP';

$string['myidpebi:event_idp_reassign_atasan'] = 'Atasan/pembimbing IDP diganti';

$string['myidpebi:reassignsupervisor'] = 'Ganti Atasan/Pembimbing IDP';
$string['myidpebi:backtomonitoring'] = 'Kembali ke Monitoring IDP';
$string['myidpebi:supervisorreassignmenthelp'] = 'Penggantian berlaku untuk IDP pada status apa pun. Status, persetujuan, dan penilaian yang sudah tercatat tidak diubah. Atasan langsung dari profil karyawan tetap dapat melakukan aksi atasan.';
$string['myidpebi:idpprogram'] = 'Program IDP';
$string['myidpebi:idpowner'] = 'Karyawan';
$string['myidpebi:idpstatus'] = 'Status IDP';
$string['myidpebi:currentsupervisor'] = 'Atasan/Pembimbing saat ini';
$string['myidpebi:newsupervisor'] = 'Atasan/Pembimbing pengganti';
$string['myidpebi:supervisorsearchplaceholder'] = 'Ketik nama atau NIK atasan/pembimbing...';
$string['myidpebi:reassignmentreason'] = 'Alasan penggantian';
$string['myidpebi:reassignmentreasonrequired'] = 'Tuliskan alasan penggantian atasan/pembimbing.';
$string['myidpebi:invalidnewsupervisor'] = 'Pilih pengguna Moodle aktif yang valid sebagai atasan/pembimbing baru.';
$string['myidpebi:supervisorcannotbeself'] = 'Karyawan tidak dapat ditunjuk sebagai atasan/pembimbing untuk IDP miliknya sendiri.';
$string['myidpebi:supervisorunchanged'] = 'Atasan/pembimbing yang dipilih sama dengan penugasan saat ini.';
$string['myidpebi:unknownsupervisor'] = 'Pengguna tidak ditemukan';
$string['myidpebi:supervisorreassignmentlog'] = 'Atasan/pembimbing diganti dari {$a->old} menjadi {$a->new}. Alasan: {$a->reason}';
$string['myidpebi:supervisorreassignmentsuccess'] = 'Atasan/pembimbing IDP berhasil diganti. Status dan data penilaian tidak diubah.';