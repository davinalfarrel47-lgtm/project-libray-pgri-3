<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    die("Akses ditolak.");
}
$type = $_GET['type'] ?? 'active_loans';

// Tentukan judul laporan
$reportTitle = "Laporan";
switch($type) {
    case 'active_loans': $reportTitle = "Laporan Peminjaman Aktif"; break;
    case 'loan_history': $reportTitle = "Laporan Riwayat Peminjaman"; break;
    case 'book_inventory': $reportTitle = "Laporan Inventaris Buku"; break;
    case 'student_data': $reportTitle = "Laporan Data Siswa"; break;
    case 'teacher_data': $reportTitle = "Laporan Data Guru"; break;
}

// Ambil nama Kepala Perpustakaan dari struktur pengurus
$kepalaPerpusName = "_______________________"; // Default jika tidak ada
try {
    $stmt = $conn->query("SELECT name FROM library_structure WHERE position LIKE '%Kepala%' LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['name'])) {
        $kepalaPerpusName = $row['name'];
    }
} catch (PDOException $e) {
    // Abaikan jika tabel belum ada atau error
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak <?php echo $reportTitle; ?></title>
    <style>
        /* General Reset */
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937; margin: 0; padding: 0; background-color: #f3f4f6; }
        
        /* Top Action Bar for Screen */
        .action-bar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .action-bar h2 { margin: 0; font-size: 16px; color: #374151; }
        
        .btn-download {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }
        
        .btn-download:hover { background-color: #dc2626; }
        
        .btn-download:disabled { background-color: #fca5a5; cursor: not-allowed; }

        .btn-cancel {
            background-color: #6b7280;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }
        
        .btn-cancel:hover { background-color: #4b5563; }

        /* Report Container - centered on screen like a paper */
        #pdf-container {
            background: white; 
            padding: 40px 50px; 
            max-width: 900px;
            margin: 0 auto 40px auto;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        /* Hide elements when actually printing natively */
        @media print {
            body { background-color: white; }
            .action-bar { display: none !important; }
            #pdf-container { box-shadow: none; margin: 0; padding: 0; max-width: 100%; }
        }

        /* Header Styling */
        .header { 
            display: flex;
            align-items: center;
            border-bottom: 3px solid #1f2937; 
            padding-bottom: 20px; 
            margin-bottom: 25px; 
        }
        
        .logo-container {
            width: 80px;
            height: 80px;
            margin-right: 20px;
            flex-shrink: 0;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }
        
        .school-info {
            flex-grow: 1;
            text-align: center;
            padding-right: 100px; /* offset for logo to keep text centered */
        }

        .school-name { 
            font-size: 28px; 
            font-weight: 800; 
            margin: 0 0 5px 0; 
            text-transform: uppercase; 
            color: #111827;
            letter-spacing: 1px;
        }
        
        .school-address { 
            font-size: 14px; 
            margin: 0; 
            color: #4b5563;
            letter-spacing: 0.5px;
        }

        /* Content Styling */
        .report-title { 
            text-align: center; 
            font-size: 20px; 
            font-weight: 800; 
            margin-bottom: 5px; 
            text-transform: uppercase;
            color: #1f2937;
        }
        
        .report-date { 
            text-align: center; 
            margin-bottom: 25px; 
            font-size: 12px; 
            color: #6b7280;
        }

        /* Table Styling */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 30px; 
        }
        
        th, td { 
            border: 1px solid #e5e7eb; 
            padding: 10px 12px; 
            text-align: left; 
            font-size: 12px; 
        }
        
        th { 
            background-color: #f3f4f6; 
            font-weight: bold; 
            text-align: center; 
            color: #374151;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        tbody tr:hover {
            background-color: #f3f4f6;
        }

        .text-center { text-align: center; }

        /* Footer Styling */
        .footer { 
            margin-top: 40px; 
            text-align: right; 
            padding-right: 20px;
        }
        
        .footer p {
            margin: 5px 0;
            color: #374151;
            font-size: 13px;
        }

        .footer .signature-name {
            font-weight: bold;
            margin-top: 20px; /* gives a little breathing room but no long line */
        }

        .loading { text-align: center; font-style: italic; color: #666; margin: 50px 0; font-size: 16px;}
        
        /* Success Message styling */
        #success-message {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: 50px auto;
        }
    </style>
</head>
<body>

    <div class="action-bar">
        <h2>Pratinjau Laporan</h2>
        <div style="display: flex; gap: 10px;">
            <button id="cancelBtn" class="btn-cancel" onclick="window.close()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                Batal
            </button>
            <button id="downloadBtn" class="btn-download" onclick="downloadPDF()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Download PDF
            </button>
        </div>
    </div>

    <div id="loading" class="loading">Memuat data laporan, mohon tunggu...</div>
    
    <div id="pdf-container" style="display: none;">
        <div class="header">
            <div class="logo-container">
                <img src="../../assets/img/school_logo.png" alt="Logo Sekolah" class="logo" crossorigin="anonymous">
            </div>
            <div class="school-info">
                <h1 class="school-name">SMP PGRI 3</h1>
                <p class="school-address">Sistem Manajemen Perpustakaan Terpadu</p>
            </div>
        </div>

        <div class="report-title"><?php echo $reportTitle; ?></div>
        <div class="report-date">Dicetak pada: <?php echo date('d-m-Y H:i'); ?></div>

        <div id="reportContent">
            <table id="dataTable">
                <thead>
                    <tr id="tableHeader">
                        <!-- Header generated by JS -->
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <!-- Data generated by JS -->
                </tbody>
            </table>
        </div>

        <div class="footer">
            <p>Mengetahui,</p>
            <p class="signature-name"><?php echo htmlspecialchars($kepalaPerpusName); ?></p>
            <p>Kepala Perpustakaan</p>
        </div>
    </div>

    <!-- Success Message Container -->
    <div id="success-message" style="display: none; text-align: center; margin-top: 50px;">
        <h2 style="color: #10b981;">✅ PDF Berhasil Diunduh!</h2>
        <p>File laporan Anda telah otomatis terdownload.</p>
        <p>Anda sudah bisa menutup tab browser ini.</p>
        <button onclick="window.close()" style="margin-top: 20px; padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 5px; cursor: pointer;">Tutup Tab</button>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Tambahkan html2pdf.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        const reportType = '<?php echo $type; ?>';
        
        $(document).ready(function() {
            $.get('../../../backend/api/api_report.php?action=' + reportType, function(res) {
                
                if(!res.success) {
                    $('#loading').hide();
                    $('#pdf-container').show();
                    $('#tableBody').html(`<tr><td colspan="10" class="text-center">Gagal memuat data: ${res.message}</td></tr>`);
                    return;
                }
                
                const data = res.data;
                let headerHtml = '';
                let bodyHtml = '';
                
                if(data.length === 0) {
                    $('#tableBody').html('<tr><td colspan="10" class="text-center">Tidak ada data untuk laporan ini.</td></tr>');
                } else {
                    if(reportType === 'active_loans') {
                        headerHtml = `
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Role / Kelas</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                        `;
                        data.forEach((row, i) => {
                            bodyHtml += `
                                <tr>
                                    <td class="text-center">${i+1}</td>
                                    <td>${row.user_name} (${row.username})</td>
                                    <td class="text-center">${row.user_role} ${row.user_class ? '- '+row.user_class : ''}</td>
                                    <td>${row.book_title}</td>
                                    <td class="text-center">${row.category || '-'}</td>
                                    <td class="text-center">${row.borrow_date}</td>
                                    <td class="text-center">${row.return_date || '-'}</td>
                                </tr>
                            `;
                        });
                    } else if(reportType === 'loan_history') {
                        headerHtml = `
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Judul Buku</th>
                            <th>Status</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                        `;
                        data.forEach((row, i) => {
                            let statusText = '';
                            if(row.status === 'borrowed') statusText = 'Dipinjam';
                            else if(row.status === 'returned') statusText = 'Dikembalikan';
                            else if(row.status === 'pending') statusText = 'Pending';
                            else if(row.status === 'overdue') statusText = 'Terlambat';
                            else if(row.status === 'pending_return') statusText = 'Proses Kembali';
                            else statusText = row.status;
                            
                            bodyHtml += `
                                <tr>
                                    <td class="text-center">${i+1}</td>
                                    <td>${row.user_name} <br><small>(${row.user_role})</small></td>
                                    <td>${row.book_title}</td>
                                    <td class="text-center">${statusText}</td>
                                    <td class="text-center">${row.borrow_date}</td>
                                    <td class="text-center">${row.actual_return_date || '-'}</td>
                                </tr>
                            `;
                        });
                    } else if(reportType === 'book_inventory') {
                        headerHtml = `
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Kategori</th>
                            <th>Stok Tersedia</th>
                            <th>Dipinjam</th>
                        `;
                        data.forEach((row, i) => {
                            bodyHtml += `
                                <tr>
                                    <td class="text-center">${i+1}</td>
                                    <td>${row.title}</td>
                                    <td class="text-center">${row.category || '-'}</td>
                                    <td class="text-center">${row.stock}</td>
                                    <td class="text-center">${row.sedang_dipinjam}</td>
                                </tr>
                            `;
                        });
                    } else if(reportType === 'student_data') {
                        headerHtml = `
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Gender</th>
                            <th>Wali Kelas</th>
                        `;
                        data.forEach((row, i) => {
                            bodyHtml += `
                                <tr>
                                    <td class="text-center">${i+1}</td>
                                    <td>${row.full_name}</td>
                                    <td class="text-center">${row.username}</td>
                                    <td class="text-center">${row.class || '-'}</td>
                                    <td class="text-center">${row.gender || '-'}</td>
                                    <td>${row.teacher_name || '-'}</td>
                                </tr>
                            `;
                        });
                    } else if(reportType === 'teacher_data') {
                        headerHtml = `
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>NIP/No</th>
                            <th>Mata Pelajaran</th>
                            <th>Gender</th>
                            <th>Jumlah Siswa Asuhan</th>
                        `;
                        data.forEach((row, i) => {
                            bodyHtml += `
                                <tr>
                                    <td class="text-center">${i+1}</td>
                                    <td>${row.full_name}</td>
                                    <td class="text-center">${row.username}</td>
                                    <td class="text-center">${row.subject || '-'}</td>
                                    <td class="text-center">${row.gender || '-'}</td>
                                    <td class="text-center">${row.jumlah_siswa}</td>
                                </tr>
                            `;
                        });
                    }
                }
                
                $('#tableHeader').html(headerHtml);
                $('#tableBody').html(bodyHtml);
                
                // Show content
                $('#loading').hide();
                $('#pdf-container').show();
                
            }, 'json').fail(function() {
                $('#loading').hide();
                $('#pdf-container').show();
                $('#tableBody').html('<tr><td colspan="10" class="text-center">Terjadi kesalahan saat memuat data laporan dari server.</td></tr>');
            });
        });

        function downloadPDF() {
            const btn = document.getElementById('downloadBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Memproses PDF...';
            btn.disabled = true;

            var opt = {
                margin:       [15, 15, 15, 15],
                filename:     'Laporan_' + reportType + '_' + new Date().getTime() + '.pdf',
                image:        { type: 'jpeg', quality: 1 },
                html2canvas:  { scale: 2, useCORS: true, logging: false }, 
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' } 
            };

            html2pdf().set(opt).from(document.getElementById('pdf-container')).save().then(function() {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>
