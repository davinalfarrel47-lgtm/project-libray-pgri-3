<?php
$file = "c:/xampp/htdocs/webperpusPGRI3/frontend/pages/student/dashboard.php";
$content = file_get_contents($file);

$html_block = <<<'EOD'
            <!-- Bagian Denda Buku Hilang -->
            <?php if (!empty($fines)): ?>
                <div class="mb-10">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-red-500">payments</span>
                        <h3 class="text-xl font-bold text-gray-800">Denda Buku Hilang</h3>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[600px]">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100">
                                        <th class="p-4 text-sm font-semibold text-gray-600">Nama Buku</th>
                                        <th class="p-4 text-sm font-semibold text-gray-600">Tanggal Lapor</th>
                                        <th class="p-4 text-sm font-semibold text-gray-600">Nominal Denda</th>
                                        <th class="p-4 text-sm font-semibold text-gray-600">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($fines as $fine): ?>
                                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                            <td class="p-4 text-sm text-gray-800 font-medium whitespace-nowrap overflow-hidden text-ellipsis max-w-xs" title="<?php echo htmlspecialchars($fine['title']); ?>"><?php echo htmlspecialchars($fine['title']); ?></td>
                                            <td class="p-4 text-sm text-gray-500 whitespace-nowrap"><?php echo htmlspecialchars(date('d M Y', strtotime($fine['tgl_denda']))); ?></td>
                                            <td class="p-4 text-sm font-bold text-gray-800 whitespace-nowrap">Rp <?php echo number_format($fine['jumlah_denda'], 0, ',', '.'); ?></td>
                                            <td class="p-4 text-sm whitespace-nowrap">
                                                <?php if ($fine['status_pembayaran'] == 'Lunas'): ?>
                                                    <span class="bg-green-100 text-green-700 px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1 w-max">
                                                        <span class="material-symbols-outlined text-[14px]">check_circle</span> Lunas
                                                    </span>
                                                <?php else: ?>
                                                    <span class="bg-red-100 text-red-700 px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1 w-max">
                                                        <span class="material-symbols-outlined text-[14px]">pending</span> Belum Lunas
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Bagian buku buku yang lagi ngetren -->
EOD;

$content = str_replace("            <!-- Bagian buku buku yang lagi ngetren -->", $html_block, $content);
file_put_contents($file, $content);
echo "Done";
